<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Mail\NewAccountCreateEmail;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use App\Jobs\RegisterUserJob;
use App\Notifications\Customer\WelcomeCustomerNotification;
use App\Services\Auth\RegisterService;
use App\Repositories\GetClientRepository;
use App\Services\Auth\GenerateTokenUserService;

class RegisterController extends Controller
{
    public function register(Request $request)
    {

        try {
            $valid = validator($request->only('phone_number', 'password', 'userName', 'email', 'residence'), [
                'phone_number' => 'required|string|max:30|unique:users,phone_number',
                'password' => 'required|string|min:8',
                'userName' => 'required|string|max:100',
                'email' => 'required|email|max:150|unique:users,email',
                'residence' => 'required|string|max:150',
            ]);

            if ($valid->fails()) {
                return response()->json(['error' => $valid->errors()], 422);
            }
            $data = request()->only('phone_number', 'password', 'userName', 'email', 'residence');
            $registerUser = (new RegisterService())->register($data);

            if ($request->filled('expo_push_token')) {
                $registerUser->update(['expo_push_token' => $request->input('expo_push_token')]);
            }

            try {
                $registerUser->notify(new WelcomeCustomerNotification());
            } catch (\Throwable $e) {
                Log::warning('Welcome notification failed: ' . $e->getMessage());
            }

            RegisterUserJob::dispatch($data);

            $client = (new GetClientRepository())->getClient();
            $tokenUser = (new GenerateTokenUserService())->generate($client, $registerUser, $data['password'], $request);
            return $tokenUser;
        } catch (\Exception $e) {
            Log::error('Register failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Une erreur est survenue lors de l\'inscription.',
            ], 500);
        }
    }
}
