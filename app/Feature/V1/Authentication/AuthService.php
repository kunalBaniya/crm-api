<?php

namespace App\Feature\V1\Authentication;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AuthService
{
    public function authenticate(array $credentials): bool
    {
        $user = User::where('username', $credentials['username'])->first();

        return ($user && Hash::check($credentials['password'], $user->password));
    }
}
