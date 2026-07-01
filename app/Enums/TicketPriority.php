<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Baixa = 'Baixa';
    case Media = 'Média';
    case Alta = 'Alta';

    public function label(): string
    {
        return $this->value;
    }
}
