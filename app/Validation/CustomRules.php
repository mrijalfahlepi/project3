<?php

namespace App\Validation;

class CustomRules
{
    /**
     * Custom strong_password rule to replace Myth:Auth's broken rule
     * in CodeIgniter 4.7+.
     *
     * @param string $value  Field value
     * @param string $error  Error that will be returned
     *
     * @return bool
     */
    public function strong_password(string $value, ?string &$error = null): bool
    {
        $value = trim($value);

        if (empty($value)) {
            $error = 'Password cannot be empty.';
            return false;
        }

        if (strlen($value) < 8) {
            $error = 'Password must be at least 8 characters long.';
            return false;
        }

        return true;
    }
}
