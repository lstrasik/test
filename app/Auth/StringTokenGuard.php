<?php

namespace App\Auth;

use Illuminate\Auth\TokenGuard;

class StringTokenGuard extends TokenGuard
{
    public function getTokenForRequest()
    {
        $token = parent::getTokenForRequest();

        return is_string($token) ? $token : null;
    }

    public function validate(array $credentials = [])
    {
        return is_string($credentials[$this->inputKey] ?? null)
            && parent::validate($credentials);
    }
}
