<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection;

interface TicketRepositoryInterface
{
    public function create(array $data): Ticket;

    public function find(string $id): ?Ticket;

    public function update(Ticket $ticket, array $data): Ticket;

    public function delete(Ticket $ticket): bool;

    public function getTicketsByRole(User $user): Collection;

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket;

    public function getManagerBoardTickets(): Collection;
}
