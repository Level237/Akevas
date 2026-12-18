<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;

class ProfileController extends Controller
{
     public function currentUser(){
        $User=Auth::guard('api')->user();
        $user=UserResource::make($User);
        
         return response()->json($user);
    }

    public function updateUser(Request $request)
    {
        $user = Auth::guard('api')->user();

        $validated = $request->validate([
            'userName' => 'required|string|max:100',
            'phone_number' => 'required|string|max:30|unique:users,phone_number,' . $user->id,
            'email' => 'required|email|max:150|unique:users,email,' . $user->id,
        ]);

        $user->userName = $validated['userName'];
        $user->phone_number = $validated['phone_number'];
        $user->email = $validated['email'];
        $user->save();

        return response()->json(UserResource::make($user));
    }
}
