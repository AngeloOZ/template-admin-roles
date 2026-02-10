<?php

namespace Modules\Shared\Infrastructure\Eloquent\Exceptions;

use Exception;

class EntityNotFoundException extends Exception
{
  protected $message;

  public function __construct($message = 'The entity was not defined')
  {
    $this->message = $message;
  }
}