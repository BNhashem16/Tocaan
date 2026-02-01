<?php

namespace App\Actions\Auth;

use App\Data\LoginUserData;
use App\Exceptions\InvalidCredentialsException;
use App\Models\User;
use App\Services\Auth\TokenService;
use Illuminate\Support\Facades\Auth;

class LoginUserAction
{
    public function __construct(
        private readonly TokenService $tokenService,
    ) {}

    public function execute(LoginUserData $data): array
    {
        if (! Auth::attempt($data->toCredentials())) {
            throw new InvalidCredentialsException;
        }

        $user = User::where('email', $data->email)->firstOrFail();

        return [
            'user' => $user,
            'token' => $this->tokenService->generate($user),
        ];
    }
}
