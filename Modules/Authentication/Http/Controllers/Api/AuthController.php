<?php

namespace Modules\Authentication\Http\Controllers\Api;

use Modules\Authentication\Http\Requests\Api\RegisterRequest;
use Modules\Authentication\Services\HalaaOtp;
use Modules\User\Transformers\Api\ClientProfileResource;
use Modules\User\Transformers\Api\ClientResource;
use Modules\Apps\Http\Controllers\Api\ApiController;
use \Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Modules\Authentication\Foundation\MobileAuthentication;
use Modules\Authentication\Http\Requests\Api\LoginRequest;
use Modules\Authentication\Http\Requests\Api\ResetPassInAuthRequest;
use Modules\Authentication\Http\Requests\Api\ResetPassOutAuthRequest;
use Modules\Authentication\Http\Requests\Api\SendOtpRequest;
use Modules\Authentication\Http\Requests\Api\VerifyAcountRequest;
use Modules\Authentication\Repositories\Api\AuthRepository;
use Modules\Authentication\Notifications\Api\RegisterNotification;
use Modules\Authentication\Notifications\Api\ResetPasswordNotification;
use Illuminate\Support\Facades\Notification;

class AuthController extends ApiController
{
    use MobileAuthentication;


    public function __construct( protected AuthRepository $repository, protected HalaaOtp $otpService )
    {}

    public function sendOtp(SendOtpRequest $request)
    {
        // try {
            $client = $this->repository->findClientByEmail($request->email);
            $otpRequest = $this->createOtp($client->phone_code, $client->phone);
            
            // try {
                Notification::route('mail', $client->email)
                ->notify((new ResetPasswordNotification($otpRequest->otp))
                ->locale(locale()));
            // } catch (\Exception $e) {
            //     Log::error($e->getMessage());
            // }
            
            return $this->response([
                    'client' => new ClientResource( $client )
                    ], __('Otp sent successfully'));

        // } catch (\Exception $e){
        //     return $this->error(__('apps::dashboard.messages.failed'));
        // }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function login(LoginRequest $request)
    {
        try{
            $client = $this->repository->findClientByLogin($request['login']);

            if(!$client)
                return $this->error(__("The provided login credentials are invalid"), [
                    'login' => [__("The provided login credentials are invalid")]
                ]);

            if (!Hash::check($request->password, $client->password)) {
                return $this->error(__("The password is incorrect"));
            }
            
            if ($client->block_status == 1) 
            {
                return $this->error(__("You have been blocked, You can't do and action"));
            } 

            $token = $this->generateToken($client);
            
            if($client->status == 0) {
                
                return $this->response([
                    'status'  => 'pending',
                    'token' => $token,
                    'client'   => new ClientProfileResource( $client ),
                ]);
            }
            
            $client = $client->load(['profile', 'categoryValues', 'categoryValues.category']);
            
            return $this->response([
                'token' => $token,
                'client'   => new ClientProfileResource( $client ),
                'status'  => 'active'
            ]);
            
        } catch (\Exception $e){
            Log::error($e->getMessage());
            return $this->error(__('apps::dashboard.messages.failed'));
        }

    }
    
    public function register( RegisterRequest $request )
    {
        try{

            $this->repository->deleteClientByEmailOrPhone($request->email, $request->phone);
            
            $client = $this->repository->register($request);
            
            $otpRequest = $this->createOtp($client->phone_code, $client->phone);
            
            try{
                Notification::route('mail', $client->email)
                    ->notify((new RegisterNotification($otpRequest->otp))
                    ->locale(locale()));
            } catch (\Exception $e) {
                Log::error($e->getMessage());
            }

            if(!$otpRequest)
                return $this->error(__('apps::dashboard.messages.failed'));

            return $this->response([
                    'client' => new ClientResource( $client )
                    ], __('Otp sent successfully'));

        } catch (\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function verifyAcount( VerifyAcountRequest $request )
    {
        try{
            $client     = $this->repository->findClientById($request->client_id);

            $otpCheck   = $this->otpCheck($client->phone_code, $client->phone, $request->otp);

            if(!$otpCheck){
                return $this->error(__('Invalid otp'));
            }

            $client->update([ 'is_verified' => 1 ]);

            $token = $this->generateToken($client);

            $client = $client->load(['profile', 'categoryValues', 'categoryValues.category']);

            return $this->response([
                'token' => $token,
                'client'   => new ClientProfileResource( $client ),
            ]);
    
        }catch(\Exception $e){
            Log::error($e->getMessage());
            return $this->error(__('apps::dashboard.messages.failed'));
        }
    }

    public function logout()
    {
        request()->user()->currentAccessToken()->delete();

        return $this->response([],  __("you are logout successful"));
    }

    public function generateToken( $client )
    {
        return $client->createToken('auth_token', ['*'])->plainTextToken;
    }

    public function resetPasswordOutAuth(ResetPassOutAuthRequest $request)
    {
        try {
            $client = $this->repository->findClientByEmail($request->email);
    
            if (!$client)
                return $this->error(__('apps::dashboard.messages.failed'));
    
            $otpCheck   = $this->otpCheck($client->phone_code, $client->phone, $request->otp);
    
            if(!$otpCheck)
                return $this->error(__('Invalid otp'));
            
            $client->password = Hash::make($request->password);
            $client->save();

            $client->tokens()->delete();

            return $this->response();
            
        } catch(\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }

    }

    public function resetPasswordInAuth(ResetPassInAuthRequest $request)
    {
        try {
            $client = request()->user();

            if (!Hash::check($request->old_password, $client->password)) 
                return $this->error( __("The old password is incorrect"));


            $client->password = Hash::make($request->password);
            $client->save();

            return $this->response();
                
        } catch(\Exception $e) {
            return $this->error(__('apps::dashboard.messages.failed'));
        }

    }

    public function deleteAccount(Request $request)
    {
        $client = request()->user();
        
        $client->tokens()->delete();
        $client->delete();

        return $this->response([], __("Account deleted successful"));
    }
}
