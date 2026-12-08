<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();

        $user = DB::transaction(function() use ($validated) {
            $user = User::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password']
        ]);

        $user->cart()->create();

        return $user;
        });
        

        $data = [
            'token' => $user->createToken('ApiRegister')->plainTextToken,
            'name' => $user->name,
            'email' => $user->email
        ];
        
        return ApiResponse::send(201,true,'You have signed up',$data);
    }

    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();
        $user = User::where('email',$credentials['email'])->first();
        if(! $user || ! Hash::check($credentials['password'], $user->password)){
            return ApiResponse::send(401,false,'Invaalid emial or paassword');
        }

        $data = [
            'token' => $user->createToken('ApiLogin')->plainTextToken,
            'name'  => $user->name,
            'email' => $user->email,
            'role'  => $user->role
        ];
        return ApiResponse::send(200,true,'You logged in',$data);
        
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return ApiResponse::send(200,true,'You Logged out');
    }
}
