<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\AuthRegisterRequest;
use App\Http\Request\AuthLoginRequest;
use App\Http\Resources\AuthResource;
use App\Models\User;

use App\Http\Controllers\Controller;
use App\Helpers\Response;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    public function register(AuthRegisterRequest $request): JsonResponse
    {
        try {
            $check = User::where('name', $request->name)->first();

            if ($check) {
                return Response::handler(
                    400,
                    'Username Already Exists!',
                    [],
                    ['name' => 'Username already exists']
                );
            }

            $user = User::create($request->all());
            $data = AuthResource::make($user)->toArray(request());

            return Response::handler(
                201,
                'User Registered Successfully',
                $data
            );

        } catch (\Exception $err) {
            return Response::handler(
                500,
                'Failed Register User',
                [],
                $err->getMessage()
            );
        }
    }

    public function login(Request $request){
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return Response::handler(
                400,
                'Username Not Found!',
                [],
                ['name' => 'Username not found']
            );
        }

        if(!Hash::check($request->password, $user->password)){
            return Response::handler(
                400,
                'Wrong Password!',
                [],
                ['password' => 'Wrong password']
            );
        }

        $token = $user->createToken('MyAppToken')->plainTextToken;

        $update = User::where('id', $user->id)->update([
            'remember_token' => $token
        ]);

        $data = AuthResource::make($user)->toArray(request());
        $data['token'] = $token;

        return Response::handler(
            200,
            'Login Success',
            $data
        );
    }

    public function logout(Request $request)
    {
        try {
            $user = $request->user(); // Ini akan otomatis dari Bearer token jika auth:sanctum digunakan

            // Hapus semua token user (atau bisa juga hanya token saat ini jika perlu)
            $user->tokens()->delete();

            // Set remember_token ke null
            $user->remember_token = null;
            $user->save();

            return Response::handler(
                200,
                'Logout Success'
            );
        }catch(Exception $e){
            return Response::handler(
                500,
                'Failed Logout',
                [],
                $e->getMessage()
            );
        }
    }

    public function user(Request $request){
        if (!$request->user()) {
            return Response::handler(
                401,
                'Unauthorized',
                [],
                ['error' => 'Unauthorized']
            );
        }

        return Response::handler(
            200,
            'Success Get User',
            Auth::user()
        );
    }
}
