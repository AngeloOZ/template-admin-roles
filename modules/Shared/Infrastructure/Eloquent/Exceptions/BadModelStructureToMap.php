<?php

namespace Modules\Shared\Infrastructure\Eloquent\Exceptions;

use Exception;

class BadModelStructureToMap extends Exception
{
    protected $message;

    public function __construct($message = "The entity can't be mapped")
    {
        $this->message = $message;
    }
}
