<?php

namespace App\Enums;

enum UserType: string
{
    case autoservicios = 'autoservicios';
    case EXTERNAL = 'external';
    case CARRIER = 'carrier';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public function label(): string
    {
        return match($this) {
            self::autoservicios => 'autoservicios Staff',
            self::EXTERNAL => 'Cliente Externo',
            self::CARRIER => 'Transportista',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::autoservicios => 'Usuario interno de autoservicios',
            self::EXTERNAL => 'Cliente externo que utiliza el servicio',
            self::CARRIER => 'Transportista que realiza entregas',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::autoservicios => '👔',
            self::EXTERNAL => '👤',
            self::CARRIER => '🚚',
        };
    }
}
