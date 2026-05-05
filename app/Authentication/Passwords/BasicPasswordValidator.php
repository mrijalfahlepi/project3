<?php

namespace App\Authentication\Passwords;

use Myth\Auth\Authentication\Passwords\ValidatorInterface;

/**
 * Basic password validator that bypasses the strict Entity dependency error 
 * from Myth:Auth CompositionValidator in CodeIgniter 4.7+.
 */
class BasicPasswordValidator implements ValidatorInterface
{
    protected $error = '';
    protected $suggestion = '';

    public function setConfig($config)
    {
        // Not strictly needed, but Myth Auth tries to call it
    }

    public function check(string $password, ?\CodeIgniter\Entity $user = null): bool
    {
        // Fallback for CI 4.7+
        // Just require a minimum of 8 characters
        if (strlen($password) < 8) {
            $this->error = 'Password must be at least 8 characters long.';
            return false;
        }

        return true;
    }

    public function error(): string
    {
        return $this->error;
    }

    public function suggestion(): string
    {
        return $this->suggestion;
    }
}
