<?php

namespace App\Policies;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function view(User $user, Ticket $ticket): bool
    {
        return match ($user->role) {
            UserRole::Cliente => $ticket->client_id === $user->id,
            UserRole::Analista => $ticket->analyst_id === $user->id || $ticket->analyst_id === null,
            UserRole::Gerente => true,
        };
    }

    public function create(User $user): bool
    {
        return in_array($user->role, [UserRole::Cliente, UserRole::Gerente], true);
    }

    public function changeStatus(User $user, Ticket $ticket): bool
    {
        return ($user->role === UserRole::Analista && $ticket->analyst_id === $user->id)
            || $user->role === UserRole::Gerente;
    }

    public function close(User $user, Ticket $ticket): bool
    {
        return ($user->role === UserRole::Cliente && $ticket->client_id === $user->id)
            || $user->role === UserRole::Gerente;
    }

    public function assignAnalyst(User $user, Ticket $ticket): bool
    {
        if ($user->role === UserRole::Gerente) {
            return true;
        }

        return $user->role === UserRole::Analista && $ticket->analyst_id === null;
    }

    public function delete(User $user, Ticket $ticket): bool
    {
        return $user->role === UserRole::Gerente;
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return match ($user->role) {
            UserRole::Cliente => $ticket->client_id === $user->id,
            UserRole::Analista => $ticket->analyst_id === $user->id,
            UserRole::Gerente => true,
        };
    }
}
