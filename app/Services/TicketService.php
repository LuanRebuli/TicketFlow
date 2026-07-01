<?php

namespace App\Services;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\TicketAssignmentException;
use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\AuditRepositoryInterface;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Database\Eloquent\Collection;

class TicketService
{
    public function __construct(
        private readonly TicketRepositoryInterface $tickets,
        private readonly AuditRepositoryInterface $audits,
    ) {
    }

    public function listForUser(User $user): Collection
    {
        return $this->tickets->getTicketsByRole($user);
    }

    public function openTicket(User $client, array $data): Ticket
    {
        return $this->tickets->create([
            'title' => $data['title'],
            'description' => $data['description'],
            'priority' => $data['priority'],
            'status' => TicketStatus::Aberto,
            'client_id' => $client->id,
            'analyst_id' => null,
        ]);
    }

    public function selfAssign(Ticket $ticket, User $analyst): Ticket
    {
        if ($analyst->role !== UserRole::Analista) {
            throw TicketAssignmentException::analystRoleRequired();
        }

        if ($ticket->analyst_id !== null) {
            throw TicketAssignmentException::alreadyAssigned();
        }

        $ticket = $this->tickets->assignAnalyst($ticket, $analyst);

        return $this->changeStatus($ticket, TicketStatus::EmAndamento, $analyst);
    }

    public function assignAnalyst(Ticket $ticket, ?User $analyst): Ticket
    {
        if ($analyst !== null && $analyst->role !== UserRole::Analista) {
            throw TicketAssignmentException::analystRoleRequired();
        }

        return $this->tickets->assignAnalyst($ticket, $analyst);
    }

    public function changeStatus(Ticket $ticket, TicketStatus $to, User $actor): Ticket
    {
        $from = $ticket->status;

        if (! $this->canTransition($ticket, $from, $to, $actor)) {
            throw InvalidStatusTransitionException::forTransition($from->value, $to->value);
        }

        return $this->tickets->update($ticket, [
            'status' => $to,
        ]);
    }

    public function delete(Ticket $ticket): bool
    {
        return $this->tickets->delete($ticket);
    }

    public function managerBoardTickets(): Collection
    {
        return $this->tickets->getManagerBoardTickets();
    }

    public function recentActivity(int $limit = 20): Collection
    {
        return $this->audits->recentActivity($limit);
    }

    private function canTransition(Ticket $ticket, TicketStatus $from, TicketStatus $to, User $actor): bool
    {
        if ($from === TicketStatus::Fechado) {
            return false;
        }

        if ($from === $to) {
            return true;
        }

        if ($actor->role === UserRole::Gerente) {
            return $to === TicketStatus::Fechado
                || ($from === TicketStatus::Resolvido && in_array($to, [TicketStatus::EmAndamento, TicketStatus::Aberto], true));
        }

        if ($actor->role === UserRole::Cliente && $ticket->client_id === $actor->id) {
            return $to === TicketStatus::Fechado
                && in_array($from, [TicketStatus::Aberto, TicketStatus::EmAndamento, TicketStatus::Resolvido], true);
        }

        if ($actor->role === UserRole::Analista && $ticket->analyst_id === $actor->id) {
            return ($from === TicketStatus::Aberto && $to === TicketStatus::EmAndamento)
                || ($from === TicketStatus::EmAndamento && $to === TicketStatus::Resolvido)
                || ($from === TicketStatus::Resolvido && in_array($to, [TicketStatus::EmAndamento, TicketStatus::Aberto], true));
        }

        return false;
    }
}
