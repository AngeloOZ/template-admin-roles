<?php

namespace App\Enums;

enum DocumentType: string
{
    case CEDULA = 'cedula';
    case PASAPORTE = 'pasaporte';
    // case NIT = 'nit';
    case RUC = 'ruc';

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_map(fn($case) => $case->label(), self::cases());
    }

    public static function options(): array
    {
        return array_combine(
            array_column(self::cases(), 'value'),
            array_map(fn($case) => $case->label(), self::cases())
        );
    }

    public function label(): string
    {
        return match($this) {
            self::CEDULA => 'Cédula de Identidad',
            self::PASAPORTE => 'Pasaporte',
            // self::NIT => 'NIT (Empresas)',
            self::RUC => 'RUC (Contribuyentes)',
        };
    }

    public function description(): string
    {
        return match($this) {
            self::CEDULA => 'Documento de identidad personal',
            self::PASAPORTE => 'Documento de viaje internacional',
            // self::NIT => 'Número de Identificación Tributaria para empresas',
            self::RUC => 'Registro Único de Contribuyentes',
        };
    }
}
