<?php

namespace App\Exceptions;

use RuntimeException;

class TicketAssignmentException extends RuntimeException
{
    public static function alreadyAssigned(): self
    {
        return new self('Este chamado já possui analista atribuído.');
    }

    public static function analystRoleRequired(): self
    {
        return new self('Somente usuários analistas podem receber chamados como analista.');
    }
}
