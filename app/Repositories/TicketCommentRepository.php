<?php

namespace App\Repositories;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use App\Repositories\Contracts\TicketCommentRepositoryInterface;

class TicketCommentRepository implements TicketCommentRepositoryInterface
{
    public function create(Ticket $ticket, User $user, string $comment): TicketComment
    {
        return TicketComment::query()->create([
            'ticket_id' => $ticket->id,
            'user_id' => $user->id,
            'comment' => $comment,
        ]);
    }
}
