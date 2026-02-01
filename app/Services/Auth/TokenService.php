<?php

namespace App\Services\Auth;

use App\Models\User;

class TokenService
{
    private const TOKEN_NAME = 'auth_token';

    public function generate(User $user): string
    {
        return $user->createToken(self::TOKEN_NAME)->plainTextToken;
    }

    public function revokeCurrent(User $user): void
    {
        $user->currentAccessToken()->delete();
    }

    public function revokeAll(User $user): void
    {
        $user->tokens()->delete();
    }
}
