<?php

namespace Modules\User\Http\Controllers\Api;

use DB;
use Illuminate\Http\Request;
use Log;
use Modules\User\Entities\Profile;
use Modules\User\Http\Requests\Api\BioRequest;
use Modules\User\Http\Requests\Api\PhotoRequest;
use Modules\Apps\Http\Controllers\Api\ApiController;
use Modules\Catalog\Entities\Package;
use Modules\User\Http\Requests\Api\PrivatePhotosRequest;
use Modules\Category\Repositories\Api\CategoryRepository;
use Modules\User\Entities\Client;
use Modules\User\Http\Requests\Api\GenderAgeRequest;
use Modules\User\Http\Requests\Api\JobRequest;
use Modules\User\Http\Requests\Api\PhoneRequest;
use Modules\User\Http\Requests\Api\ProfilePhotoRequest;
use Modules\User\Http\Requests\Api\ProfileRequest;
use Modules\User\Http\Requests\Api\StateRequest;
use Modules\User\Repositories\Api\ClientRepository;
use Modules\User\Repositories\Api\ProfileRepository;
use Modules\User\Transformers\Api\ClientProfileResource;
use Modules\User\Transformers\Api\PhotoResource;
use Modules\User\Transformers\Api\ShowProfilesResource;
use Modules\User\Http\Requests\Api\SubscribePackageRequest;
use Modules\User\Repositories\Api\SubscriptionRepository;

class ProfileController extends ApiController
{
    protected $repository;

    public function __construct(ProfileRepository $repository)
    {
        $this->repository = $repository;
    }

    public function privatePhotos()
    {
        $client = request()->user();
    
        $photos = $client->getMedia('private_photos');
    
        return $this->response(['photos' => PhotoResource::collection($photos)]);
    }

    public function addPhoto(PhotoRequest $request)
    {
        try {
            $client = request()->user();

            if ($request->hasFile('photo')) {
                $client->addMediaFromRequest('photo')->toMediaCollection('private_photos');

                return $this->response([], __('apps::dashboard.messages.created'));
            }

            return $this->error(__('apps::dashboard.messages.failed'));

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function deletePhoto($photoId)
    {
        try {
            $client = request()->user();
    
            $photos = $client->getMedia('private_photos');

            if( $client->profile->gender == 'male' && count($photos->toArray()) <= Client::MIN_PRIVATE_PHOTOS){
                return $this->error(__('Can\'t delete. Minimum private photos is ') . Client::MIN_PRIVATE_PHOTOS);
            }

            $photo = $photos->where('id', $photoId)->first();
    
            if(!$photo)
              return $this->error(__('Photo not found'));
    
            $photo->delete();
            
            return $this->response([], __('apps::dashboard.messages.deleted'));
        } catch (\Throwable $th) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }

    }

    public function showProfiles(Request $request)
    {
        try {
            $query = $this->repository->query($request);

            $data = $query->paginate(3);
            return $this->paginateResponse(
                $data, 
                ShowProfilesResource::class
            );
        } catch (\Throwable $th) {
            return Profile::where('id', 0)->paginate();
        }
    }
    
    public function ignoredProfiles(Request $request)
    {
        try {
            $data = $this->repository->ignoredQuery($request)->get();

            return $this->response([
                'profiles' => ShowProfilesResource::collection($data)
            ]);
        } catch (\Throwable $th) {
            return Profile::where('id', 0)->get();
        }
    }

    public function showProfile()
    {
        $client = request()->user()->load(['profile', 'categoryValues', 'categoryValues.category']);
        
        return $this->response(['client' => new ClientProfileResource($client)]);
    }

    public function updateProfile(ProfileRequest $request, CategoryRepository $categoryRepo, ClientRepository $clientRepo)
    {
        DB::beginTransaction();
        try {
            $updateProfile       = $this->repository->update($request);
            $updateClient       = $clientRepo->update($request);

            if ($request->has('questions')) {
                $categoryRepo->answerQuestions($request->questions);
            }
            
            if (!$updateProfile || !$updateClient){
                DB::rollBack();
                return $this->error(__('apps::dashboard.messages.failed'));
            }

            DB::commit();

            $client = $updateClient->load(['profile', 'categoryValues', 'categoryValues.category']);

            return $this->response([
                'client'   => new ClientProfileResource( $client ),
            ]);
        } catch (\PDOException $e) {
            DB::rollBack();
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateGenderAge(GenderAgeRequest $request)
    {
        try {
            $update = $this->repository->update($request);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response([]);
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updatePhone(PhoneRequest $request, ClientRepository $clientRepo)
    {
        try {
            $update = $clientRepo->update($request);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response([]);
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateBio(BioRequest $request)
    {
        try {
            $update = $this->repository->updateBio($request);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response([]);
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateJob(JobRequest $request)
    {
        try {
            $update = $this->repository->update($request);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response([]);
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateState(StateRequest $request)
    {
        try {
            $update = $this->repository->update($request);

            if (!$update)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response();
        } catch (\PDOException $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updatePrivatePhotos(PrivatePhotosRequest $request)
    {
        try {
            $client = request()->user();

            if ($request->hasFile('photos')) {

                $client->clearMediaCollection('private_photos');

                foreach ($request->file('photos') as $photo) {
                    $client->addMedia($photo)->toMediaCollection('private_photos');
                }
            }

            return $this->response([], __('apps::dashboard.messages.created'));

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateProfilePhoto(ProfilePhotoRequest $request, SubscriptionRepository $subscriptionRepo)
    {
        DB::beginTransaction();
        try {
            
            $client = request()->user();

            $client->clearMediaCollection('images');
            $client->addMediaFromRequest('photo')->toMediaCollection('images');

            $client = $client->load(['profile', 'categoryValues', 'categoryValues.category']);

            if($freePackage = Package::freePackage($client->profile->is_egyptian)->first()){
                $subscriptionRepo->requestSubscription($client, $freePackage->id);
            }

            $client->status = 1;
            $client->save();

            DB::commit();
            return $this->response([
                'client'   => new ClientProfileResource( $client ),
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return $this->error($e->getMessage());
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function updateProfilePhotoAuth(ProfilePhotoRequest $request)
    {
        try {

            $client = request()->user();
            $client->clearMediaCollection('images');
            $client->addMediaFromRequest('photo')->toMediaCollection('images');

            return $this->response([
                'photo' =>  $client->getFirstMedia('images')?->getUrl() ?? null,
            ]);

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function subscribePackage(SubscribePackageRequest $request)
    {
        try {
            $client = request()->user();

            if ($request->hasFile('photo')) {

                $client->clearMediaCollection('images');
                $client->addMediaFromRequest('photo')->toMediaCollection('images');

                return $this->response([]);
            }

            return $this->error(__('apps::dashboard.messages.failed'));

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }
}
