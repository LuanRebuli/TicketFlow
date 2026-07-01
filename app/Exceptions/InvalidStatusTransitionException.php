<?php

namespace App\Exceptions;

use RuntimeException;

class InvalidStatusTransitionException extends RuntimeException
{
    public static function forTransition(string $from, string $to): self
    {
        return new self("Transição de status inválida: {$from} para {$to}.");
    }
}
