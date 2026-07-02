<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\SignupRequest;
use App\Http\Resources\UserResource;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function signup(SignupRequest $req)
    {
        $user = User::create([
            'name' => $req -> name,
            'email' => $req -> email,
            'password' => Hash::make($req->password),
        ]);

        Auth::login($user);

        return new UserResource($user);
    }

    public function login(LoginRequest $req)
    {
        if (!Auth::attempt($req->only('email','password'))) {
            return response()->json(['message' => 'Invalid user'],401);
        }

        return new UserResource(Auth::user());
    }

    public function user()
    {
        return new UserResource(Auth::user());
    }

    public function logout()
    {
        Auth::logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return response()->json(['message' => 'Logged out']);
    }
}
