<?php

namespace App\Rules;

use Illuminate\Contracts\Validation\Rule;
use Illuminate\Support\Str;

class Password implements Rule
{
    protected $length = 8;
    protected $requireUppercase = false;
    protected $requireNumeric = false;
    protected $requireSpecialCharacter = false;

    public function passes($attribute, $value)
    {
        if (Str::length($value) < $this->length) {
            return false;
        }

        if ($this->requireUppercase && Str::lower($value) === $value) {
            return false;
        }

        if ($this->requireNumeric && ! preg_match('/[0-9]/', $value)) {
            return false;
        }

        if ($this->requireSpecialCharacter && ! preg_match('/[^A-Za-z0-9]/', $value)) {
            return false;
        }

        return true;
    }

    public function message()
    {
        return 'The password must be at least 8 characters.';
    }

    public static function defaults()
    {
        return new static();
    }
}