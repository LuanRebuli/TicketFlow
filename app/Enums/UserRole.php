<?php

namespace App\Enums;

enum UserRole: string
{
    case Cliente = 'cliente';
    case Analista = 'analista';
    case Gerente = 'gerente';

    public function label(): string
    {
        return match ($this) {
            self::Cliente => 'Cliente',
            self::Analista => 'Analista',
            self::Gerente => 'Gerente',
        };
    }
}
