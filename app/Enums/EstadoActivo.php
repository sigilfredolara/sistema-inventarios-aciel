<?php

namespace App\Enums;

enum EstadoActivo: string
{
    case Disponible = 'Disponible';
    case Asignado = 'Asignado';
    case Mantenimiento = 'Mantenimiento';
    case Baja = 'De baja';

    public function etiqueta(): string
    {
        return $this->value;
    }

    public function color(): string
    {
        return match ($this) {
            self::Disponible => 'success',
            self::Asignado => 'warning',
            self::Mantenimiento => 'info',
            self::Baja => 'danger',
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
