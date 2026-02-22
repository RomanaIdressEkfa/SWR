<?php

namespace App\Http\Responses;

use Laravel\Fortify\Contracts\LoginResponse as LoginResponseContract;

class LoginResponse implements LoginResponseContract
{
    public function toResponse($request)
    {
        $user = auth()->user();

        if ($user && $user->isAdmin()) {
            return redirect()->intended('/admin/dashboard');
        }

        if ($user && $user->isEmployee()) {
            return redirect()->intended('/admin/dashboard');
        }

        return redirect()->intended(config('fortify.home'));
    }
}
