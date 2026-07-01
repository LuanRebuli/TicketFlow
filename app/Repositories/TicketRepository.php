<?php

namespace App\Repositories;

use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TicketRepository implements TicketRepositoryInterface
{
    public function create(array $data): Ticket
    {
        return Ticket::query()->create($data);
    }

    public function find(string $id): ?Ticket
    {
        return Ticket::query()
            ->with(['client', 'analyst', 'comments.user'])
            ->find($id);
    }

    public function update(Ticket $ticket, array $data): Ticket
    {
        $ticket->update($data);

        return $ticket->refresh();
    }

    public function delete(Ticket $ticket): bool
    {
        return (bool) $ticket->delete();
    }

    public function getTicketsByRole(User $user): Collection
    {
        return Ticket::query()
            ->with(['client', 'analyst'])
            ->when($user->role === UserRole::Cliente, fn ($query) => $query->where('client_id', $user->id))
            ->when($user->role === UserRole::Analista, function ($query) use ($user) {
                $query->where(function ($nested) use ($user) {
                    $nested->where('analyst_id', $user->id)
                        ->orWhereNull('analyst_id');
                });
            })
            ->latest()
            ->get();
    }

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket
    {
        $ticket->update([
            'analyst_id' => $analyst?->id,
        ]);

        return $ticket->refresh();
    }

    public function getManagerBoardTickets(): Collection
    {
        return Ticket::query()
            ->with(['client', 'analyst'])
            ->latest()
            ->get();
    }
}
