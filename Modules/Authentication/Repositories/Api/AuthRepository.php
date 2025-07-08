<?php

namespace Modules\Authentication\Repositories\Api;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Modules\User\Entities\Client;
use Modules\User\Repositories\Api\ProfileRepository;

class AuthRepository
{
    protected $client;
    protected $profileRepo;
    
    function __construct(Client $client, ProfileRepository $profileRepo)
    {
        $this->client = $client;
        $this->profileRepo = $profileRepo;
    }

    public function register( Request $request )
    {
        DB::beginTransaction();

        try {
            $phoneOrFakeMobile =  $request['phone'] ?? $this->generateFakeMobileNumber();

            $client = $this->client->create([
                'name'        => $request['name'],
                'email'       => $request['email'],
                'phone'       => $phoneOrFakeMobile,
                'phone_code'  => $request['phone_code'] ?? '+20',
                'password'    => Hash::make($request['password']),
                'status'       => 0,
                'is_verified' => 0
            ]);

            $this->profileRepo->create($request, $client);

            DB::commit();
            return $client;
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    protected function generateFakeMobileNumber(): string
    {
        $fakePrefix = '123'; 
        $number = $fakePrefix . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
        
        $maxAttempts = 5;
        $attempts = 0;
        
        while ($this->client->where('phone', $number)->exists()) {
            $number = $fakePrefix . str_pad(mt_rand(0, 999999999), 9, '0', STR_PAD_LEFT);
            $attempts++;
            
            if ($attempts >= $maxAttempts) {
                throw new \RuntimeException('Failed to generate unique fake mobile number');
            }
        }
    
        return $number;
    }

    public function findClientByEmail($email)
    {
        return $this->client->where('email', $email)->first();
    }

    public function findClientByPhone($phone)
    {
        return $this->client->where('phone', $phone)->first();
    }

    public function findClientById($id)
    {
        return $this->client->find($id);
    }

    public function clientByEmailOrPhone($email, $phone)
    {
        $client = $this->client->query()
                    ->when($email, function ($query) use ($email) {
                        $query->where('email', $email);
                    })
                    ->when($phone, function ($query) use ($phone) {
                        $query->orWhere('phone', $phone);
                    })
                    ->first();

        return $client;
    }

    public function findClientByLogin($login)
    {
        return $this->client
                    ->where('is_verified', 1)
                    ->where(function ($query) use ($login) {
                        $query->where('email', $login)
                              ->orWhere('phone', $login);
                    })
                    ->first();
    }

    public function deleteClientByEmailOrPhone($email, $phone)
    {
        return $this->clientByEmailOrPhone($email, $phone)
                    ?->where('is_verified', 0)?->forceDelete();
    }
}
