<?php

namespace Modules\Shared\Infrastructure\Http\Responses;

class FlashMessages
{
    private const SUCCESS = 'success';
    private const DANGER = 'danger';
    private const WARNING = 'warning';
    private const INFO = 'info';

    public function __construct(
        private string $type,
        private string $title,
        private string $message
    ) {}

    private function toArray(): array
    {
        return [
            'type' => $this->type,
            'title' => $this->title,
            'message' => $this->message
        ];
    }

    public static function success(string $title, string $message): array
    {
        return (new self(self::SUCCESS, $title, $message))->toArray();
    }

    public static function danger(string $title, string $message): array
    {
        return (new self(self::DANGER, $title, $message))->toArray();
    }

    public static function warning(string $title, string $message): array
    {
        return (new self(self::WARNING, $title, $message))->toArray();
    }
}
