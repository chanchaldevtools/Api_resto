<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\User\LoginRequest;
use App\Http\Requests\Api\User\RegisterRequest;
use App\Http\Responses\ApiResponse;
use App\Http\Resources\User\UserResource;
use App\Services\User\AuthService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function login(LoginRequest $request, AuthService $authService): JsonResponse
    {
        return $this->tokenResponse(
            $authService->login($request->validated()),
            $request
        );
    }

    public function register(RegisterRequest $request, AuthService $authService): JsonResponse
    {
        return $this->tokenResponse(
            $authService->register($request->validated()),
            $request,
            Response::HTTP_CREATED
        );
    }

    public function me(Request $request): JsonResponse
    {
        return ApiResponse::resource(new UserResource($request->user()));
    }

    public function logout(): JsonResponse
    {
        Auth::guard('api')->logout();

        return ApiResponse::message('Logged out successfully.');
    }

    private function tokenResponse(array $result, Request $request, int $status = Response::HTTP_OK): JsonResponse
    {
        return ApiResponse::success(
            [
                'access_token' => $result['token'],
                'token_type' => 'Bearer',
                'expires_in' => (int) config('jwt.ttl') * 60,
                'user' => (new UserResource($result['user']))->resolve($request),
            ],
            $status
        );
    }
}
