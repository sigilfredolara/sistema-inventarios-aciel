<?php

namespace App\Enums;

enum Perfil: int
{
    case Administrador = 1;
    case Operador = 2;
    case Consulta = 3;

    public function etiqueta(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Operador => 'Operador',
            self::Consulta => 'Consulta',
        };
    }

    /** @return array<int, string> */
    public static function opciones(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $caso) => [$caso->value => $caso->etiqueta()])
            ->all();
    }
}
