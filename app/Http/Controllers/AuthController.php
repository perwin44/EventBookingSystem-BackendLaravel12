<?php

namespace App\Http\Controllers;

use App\Http\Requests\AuthRequest;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\JsonResponse;

class AuthController extends Controller
{
    public function register(AuthRequest $request): JsonResponse
    {
        $data = $request->validated();
        $user = User::create([
            ...$data,
            'password' => Hash::make($data['password'])
        ]);
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['status'=>'success','data'=>['user'=>$user,'token'=>$token]], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $credentials = $request->validate([
            'email' => ['required','email'],
            'password' => ['required']
        ]);
        $user = User::where('email', $credentials['email'])->first();
        if (!$user || !\Hash::check($credentials['password'], $user->password)) {
            return response()->json(['status'=>'error','message'=>'Invalid credentials'], 422);
        }
        $token = $user->createToken('api')->plainTextToken;
        return response()->json(['status'=>'success','data'=>['user'=>$user,'token'=>$token]]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status'=>'success','message'=>'Logged out']);
    }

    public function me(Request $request): JsonResponse
    {
        return response()->json(['status'=>'success','data'=>$request->user()]);
    }
}
