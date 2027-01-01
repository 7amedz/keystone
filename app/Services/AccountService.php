<?php

namespace App\Services;

use App\Models\User;
use App\Notifications\SetPasswordNotification;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class AccountService
{
    public function create(string $name, string $email, string $role, ?int $departmentId = null): User
    {
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Str::random(32),
            'department_id' => $departmentId,
        ]);

        $user->assignRole($role);

        $user->notify(new SetPasswordNotification(Password::createToken($user)));

        return $user;
    }
}
