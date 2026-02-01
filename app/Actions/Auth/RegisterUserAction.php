<?php

namespace App\Actions\Auth;

use App\Data\RegisterUserData;
use App\Models\User;
use App\Services\Auth\TokenService;
use Illuminate\Support\Facades\Hash;

class RegisterUserAction
{
    public function __construct(
        private readonly TokenService $tokenService,
    ) {}

    public function execute(RegisterUserData $data): array
    {
        $user = $this->createUser($data);

        return [
            'user' => $user,
            'token' => $this->tokenService->generate($user),
        ];
    }

    private function createUser(RegisterUserData $data): User
    {
        return User::create([
            'name' => $data->name,
            'email' => $data->email,
            'password' => Hash::make($data->password),
        ]);
    }
}
