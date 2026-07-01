<?php

namespace App\Repositories\Contracts;

use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;

interface TicketCommentRepositoryInterface
{
    public function create(Ticket $ticket, User $user, string $comment): TicketComment;
}
