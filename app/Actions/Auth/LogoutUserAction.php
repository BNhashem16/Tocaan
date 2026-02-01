<?php

namespace App\Actions\Auth;

use App\Models\User;
use App\Services\Auth\TokenService;

class LogoutUserAction
{
    public function __construct(
        private readonly TokenService $tokenService,
    ) {}

    public function execute(User $user): void
    {
        $this->tokenService->revokeCurrent($user);
    }
}
