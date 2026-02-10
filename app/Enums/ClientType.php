<?php

namespace App\Enums;

enum ClientType: string
{
    case BUSINESS = 'business';
    case INDIVIDUAL = 'individual';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::BUSINESS => 'Business',
            self::INDIVIDUAL => 'Individual',
        };
    }

    public function identificationLength(): int
    {
        return match($this) {
            self::BUSINESS => 13,    // RUC
            self::INDIVIDUAL => 10,  // Cédula
        };
    }

    public function identificationLabel(): string
    {
        return match($this) {
            self::BUSINESS => 'RUC',
            self::INDIVIDUAL => 'Cédula',
        };
    }
}
