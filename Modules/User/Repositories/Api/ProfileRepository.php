<?php

namespace Modules\User\Repositories\Api;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Log;
use Modules\Catalog\Entities\ClientRequest;
use Modules\Catalog\Entities\Ignore;
use Modules\Category\Entities\CategoryValue;
use Modules\User\Entities\Profile;

class ProfileRepository
{
    protected $profile;

    function __construct(Profile $profile)
    {
        $this->profile = $profile;
    }

    public function baseQuery($request)
    {
        $query = $this->profile
            ->query()
            ->with([
                'client:id,name',
                'client.categoryValues',
                'client.categoryValues.category:id,title',
                'state',
                'country'
            ])
            ->whereHas('client', function ($q) {
                $q->where('status', 1)
                    ->where('is_verified', 1)
                    ->where('block_status', 0);
            });

        $query = $this->appendFilter($query, $request);

        return $query;
    }

    public function query($request)
    {
        $client = request()->user();
        $clientProfile = $client->profile;
        $profileId = $clientProfile->id;

        $gender = $clientProfile->gender === 'male' ? 'female' : 'male';

        $excludedClientIds = $this->getExcludedClientIds($client->id);

        return $this->baseQuery($request)
            ->where('id', '!=', $profileId)
            ->where('gender', $gender)
            ->whereNotIn('client_id', $excludedClientIds);
    }

    public function ignoredQuery($request)
    {
        $client = request()->user()->load('ignoredClients');

        $ignoredClientIds = $client->ignoredClients()
            ->where('can_show', true)
            ->orderByPivot('created_at', 'desc')
            ->pluck('clients.id')
            ->toArray();

        return $this->baseQuery($request)
            ->whereIn('client_id', $ignoredClientIds)
            ->when($ignoredClientIds != [], function ($q) use ($ignoredClientIds) {
                $q->orderByRaw('FIELD(client_id, ' . implode(',', $ignoredClientIds) . ')');
            });
    }

    /**
     * Append custom filter
     *
     * @param \Illuminate\Database\Eloquent\Builder $query
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function appendFilter(&$query, $request): \Illuminate\Database\Eloquent\Builder
    {
        $query
            ->when($request->length_from && $request->length_to, function ($q) use ($request) {

                return $q->whereBetween('length', [$request->length_from, $request->length_to]);
            })
            ->when($request->age_from && $request->age_to, function ($q) use ($request) {

                return $q->whereBetween('age', [$request->age_from, $request->age_to]);
            })
            ->when($request->country_id, function ($q) use ($request) {
                return $q->whereHas('state', function ($q) use ($request) {
                    $q->where('country_id', $request->country_id);
                });
            })
//             ->when($request->answers && is_array($request->answers), function ($q) use ($request) {
//                 $q->whereHas('client.categoryValues', function ($q) use ($request) {
//                     $q->whereIn('category_value_id', $request->answers);
//                 });
            ->when($request->answers && is_array($request->answers), function($q) use($request){
                $cat = CategoryValue::whereIn('id', $request->answers)
                ->get()->groupBy('category_id');
                foreach($cat as $key => $value){
                    $q->whereHas('client.categoryValues', fn($q) => 
                        $q->whereIn('category_value_id', (array)$value->pluck('id')->toArray())
                    );
                }
            });

        return $query;
    }

    protected function ignoresClientIds($clientId): array
    {
        return Ignore::query()
            ->where(function ($query) use ($clientId) {
                $query->where('ignored_id', $clientId)
                    ->orWhere('ignorer_id', $clientId);
            })
            ->selectRaw("
                CASE 
                    WHEN ignored_id = {$clientId} THEN ignorer_id 
                    ELSE ignored_id 
                END as target_id
            ")
            ->pluck('target_id')
            ->toArray();
    }

    protected function requestsClientIds($clientId): array
    {
        return ClientRequest::query()
            ->where(function ($query) use ($clientId) {
                $query->where('sender_id', $clientId)
                    ->orWhere('receiver_id', $clientId);
            })
            ->selectRaw("
                CASE 
                    WHEN sender_id = {$clientId} THEN receiver_id 
                    ELSE sender_id 
                END as target_id
            ")
            ->pluck('target_id')
            ->toArray();
    }

    public function getExcludedClientIds($clientId): array
    {
        $ignores = $this->ignoresClientIds($clientId);
        $requests = $this->requestsClientIds($clientId);
        return array_values(array_unique(array_merge($ignores, $requests)));
    }

    public function create(Request $request, $client)
    {
        DB::beginTransaction();

        try {

            $profile = $client->profile()->create([
                'state_id'      => $request['state_id'] ?? null,
                'age'           => $request['age'] ?? null,
                'year_of_birth' => $this->profile::calculateYearOfBirth($request['age']),
                'length'        => $request['length'] ?? null,
                'gender'        => $request['gender'] ?? 'male',
                'national_id'   => $request['national_id'] ?? null,
                'education'     => $request['education'] ?? null,
                'job'           => $request['job'] ?? null,
                'bio'           => $request['bio'] ?? null,
                'likes_count'   => $request['likes_count'] ?? 0,
                'image_status'  => $request['image_status'] ?? 0,
            ]);

            DB::commit();
            return $profile;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function update(Request $request)
    {
        DB::beginTransaction();

        try {
            $client = request()->user();
            $profile = $this->findByClientId($client->id);

            $profile->update($request->validated());

            if ($request->has('age')) {
                $profile->year_of_birth = $this->profile::calculateYearOfBirth($request->age);
                $profile->save();
            }

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function updateBio(Request $request)
    {
        DB::beginTransaction();

        try {
            $client = request()->user();
            $profile = $this->findByClientId($client->id);

            $profile->bio = $request->bio;
            $profile->save();

            DB::commit();

            return true;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    public function findById($id)
    {
        return $this->profile->findOrFail($id);
    }

    public function findByClientId($client_id)
    {
        return $this->profile->with(['client', 'country'])->where('client_id', $client_id)->first();
    }

    public function queryByClientsIds($ids)
    {
        try {
            if (!$ids) {
                return $this->profile->whereRaw('1 = 0');
            }

            return $this->profile->whereIn('client_id', $ids);
        } catch (\Exception $e) {
            return $this->profile->whereRaw('1 = 0');
        }
    }
}
