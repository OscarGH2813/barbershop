<?php

namespace App\Exceptions;

use Exception;

class SlotNotAvailableException extends Exception
{
    public function __construct(string $message = 'El horario seleccionado no está disponible.')
    {
        parent::__construct($message, 409);
    }
}
