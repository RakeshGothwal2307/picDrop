<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Facades\Hash;

class MatchAdminOldPassword implements Rule
{
    public function passes($attribute, $value)
    {
        return Hash::check($value, auth()->guard('admin')->user()->password);
    }

    public function message()
    {
        return 'The :attribute is match with old password.';
    }
}
