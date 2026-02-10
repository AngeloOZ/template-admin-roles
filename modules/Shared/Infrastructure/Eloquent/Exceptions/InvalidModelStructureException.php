<?php

namespace Modules\Shared\Infrastructure\Eloquent\Exceptions;

use Exception;

class InvalidModelStructureException extends Exception
{
    protected $message;

    public function __construct($message = "The model structure is invalid")
    {
        $this->message = $message;
    }
}
