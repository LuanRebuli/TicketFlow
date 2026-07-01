<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTicketCommentRequest;
use App\Models\Ticket;
use App\Services\TicketCommentService;
use Illuminate\Http\RedirectResponse;

class TicketCommentController extends Controller
{
    public function __construct(
        private readonly TicketCommentService $comments,
    ) {
    }

    public function store(StoreTicketCommentRequest $request, Ticket $ticket): RedirectResponse
    {
        $this->comments->addComment($ticket, $request->user(), $request->validated('comment'));

        return redirect()->route('tickets.show', $ticket)
            ->with('status', 'Comentário adicionado.');
    }
}
