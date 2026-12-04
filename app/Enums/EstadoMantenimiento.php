<?php

namespace App\Enums;

enum EstadoMantenimiento: string
{
    case Pendiente = 'Pendiente';
    case EnProceso = 'En proceso';
    case Completado = 'Completado';
    case Cancelado = 'Cancelado';

    public function color(): string
    {
        return match ($this) {
            self::Pendiente => 'warning',
            self::EnProceso => 'info',
            self::Completado => 'success',
            self::Cancelado => 'secondary',
        };
    }

    /** @return array<string, string> */
    public static function opciones(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $caso) => [$caso->value => $caso->value])
            ->all();
    }
}
