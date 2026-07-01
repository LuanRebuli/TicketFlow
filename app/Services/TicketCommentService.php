<?php

namespace App\Services;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use App\Repositories\Contracts\TicketCommentRepositoryInterface;

class TicketCommentService
{
    public function __construct(
        private readonly TicketCommentRepositoryInterface $comments,
    ) {
    }

    public function addComment(Ticket $ticket, User $user, string $comment): TicketComment
    {
        return $this->comments->create($ticket, $user, $comment);
    }
}
