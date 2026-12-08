<?php

namespace App\Http\Controllers;

use App\Helpers\ApiResponse;
use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function register(RegisterRequest $request)
    {
        $validated = $request->validated();
        $user = User::create([
            'name'  => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password']
        ]);
        $user->role = 'admin';
        $user->save();

        $data = [
            //'token' => $user->createToken('AdminRegister')->plainTextToken,
            'name' => $user->name,
            'email' => $user->email
        ];
        return ApiResponse::send(201,true,'Admin Signed Up',$data);
    }
}
