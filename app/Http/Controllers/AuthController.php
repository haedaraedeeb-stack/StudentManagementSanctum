<?php

namespace App\Http\Controllers;
use App\Models\User;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Http\Requests\LoginUserRequest;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(RegisterUserRequest $request)
    {
        $data = $request->validated();
        $user = User::create($data);
        $token = $user->createToken($request->name);
        return response()->json([
            'user' => $user ,
            'token' => $token->plainTextToken
        ] , 201);
    }
    public function login(LoginUserRequest $request)
    {
        $data = $request->validated();
        $user = User::where('email' , $data['email'])->first();
        if(!$user || !Hash::check($data['password'] , $user->password))
        {
            return response()->json([
                'message' => "The Fields is not correct",
            ], 401);
        }
        else{
        $token = $user->createToken($user->name);
            return response()->json([
                'message' => "$user->name . Loged in ",
                'usre' => $user ,
                'token' => $token->plainTextToken
            ] , 200);
        }
    }
    public function logout(Request $request)
    {
        $request->user()->tokens()->delete();
        return [
            'message' => 'you are logout.'
        ];
    }
}
