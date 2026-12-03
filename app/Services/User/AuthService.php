<?php

namespace App\Services\User;

use App\Models\User;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Support\Facades\Hash;
use Tymon\JWTAuth\Facades\JWTAuth;

class AuthService
{
    public function login(array $credentials): array
    {
        $user = User::query()->where('email', $credentials['email'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw new AuthenticationException('The provided credentials are incorrect.');
        }

        return $this->issueToken($user);
    }

    public function register(array $attributes): array
    {
        return $this->issueToken(User::query()->create($attributes));
    }

    private function issueToken(User $user): array
    {
        return [
            'token' => JWTAuth::fromUser($user),
            'user' => $user,
        ];
    }
}
