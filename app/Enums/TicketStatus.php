<?php

namespace App\Enums;

enum TicketStatus: string
{
    case Aberto = 'Aberto';
    case EmAndamento = 'Em Andamento';
    case Resolvido = 'Resolvido';
    case Fechado = 'Fechado';

    public function label(): string
    {
        return $this->value;
    }
}
