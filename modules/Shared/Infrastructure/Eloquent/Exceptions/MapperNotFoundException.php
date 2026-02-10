<?php

namespace Modules\Shared\Infrastructure\Eloquent\Exceptions;

use Exception;

class MapperNotFoundException extends Exception
{
  protected $message;

  public function __construct($message = 'The mapper was not defined')
  {
    $this->message = $message;
  }
}