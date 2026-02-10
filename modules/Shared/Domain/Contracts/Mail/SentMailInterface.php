<?php

namespace Modules\Shared\Domain\Contracts\Mail;

use Symfony\Component\Mime\Email;

interface SentMailInterface
{
    public function toResponseEmail(Email $data): void;
}
