<?php

namespace App\Exceptions;

use Exception;

class RegisterationException extends Exception
{
    /**
     * Get the exception's context information.
     *
     * @return array<string, mixed>
     */
    public function context(): array
    {
        return ['registeration data' => $this];
    }
}
