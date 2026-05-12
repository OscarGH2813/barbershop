<?php

namespace App\Exceptions;

use Exception;

class ServiceNotOfferedByBarberException extends Exception
{
    public function __construct(string $message = 'El barbero no ofrece este servicio.')
    {
        parent::__construct($message, 422);
    }
}
