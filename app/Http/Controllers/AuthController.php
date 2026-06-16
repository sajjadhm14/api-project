<?php

namespace App\Http\Controllers;

use App\DTO\CreateUserData;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class AuthController extends Controller
{
    public function __construct(
        public readonly AuthUseCase $authUseCase,
        public readonly UserUseCase $userUseCase
    ){
    }
    public function register(Request $request):JsonResponse
    {
        try {
            $this->userUseCase->createUserByMobile(
                new CreateUserData(
                    mobile: $request->string('mobile')->value(),
                )
            );
        }catch(Throwable $e){

        }
        return responder()->successData();
    }

   public function login(Request $request)
    {
        $credentials = $request->only('username', 'password');

        if (!Auth::attempt($credentials)) {
            return response()->json(['message' => 'Invalid credentials'], 401);
        }

        $user = $request->user();
        $token = $user->createToken('api_token')->plainTextToken;

        return response()->json([
            'token' => $token,
        ]);
    }

    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['message' => 'Logged out']);
    }
}
