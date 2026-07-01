<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Exceptions\InvalidStatusTransitionException;
use App\Http\Requests\AssignAnalystRequest;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function __construct(
        private readonly TicketService $tickets,
    ) {
    }

    public function index(): View
    {
        $tickets = $this->tickets->listForUser(request()->user());

        return view('tickets.index', ['tickets' => $tickets]);
    }

    public function create(): View
    {
        $this->authorize('create', Ticket::class);

        return view('tickets.create');
    }

    public function store(StoreTicketRequest $request): RedirectResponse
    {
        $ticket = $this->tickets->openTicket($request->user(), $request->validated());

        return redirect()->route('tickets.show', $ticket)
            ->with('status', 'Chamado aberto com sucesso.');
    }

    public function show(Ticket $ticket): View
    {
        $this->authorize('view', $ticket);

        return view('tickets.show', ['ticket' => $ticket]);
    }

    public function assign(AssignAnalystRequest $request, Ticket $ticket): RedirectResponse|JsonResponse
    {
        if ($request->user()->role === UserRole::Analista) {
            $this->tickets->selfAssign($ticket, $request->user());
        } else {
            $analystId = $request->validated('analyst_id');
            $analyst = $analystId
                ? User::query()->where('role', UserRole::Analista)->findOrFail($analystId)
                : null;

            $this->tickets->assignAnalyst($ticket, $analyst);
        }

        if ($request->wantsJson()) {
            return response()->json(['status' => 'ok']);
        }

        return redirect()->back()->with('status', 'Chamado atribuído com sucesso.');
    }

    public function transition(UpdateTicketStatusRequest $request, Ticket $ticket): RedirectResponse
    {
        try {
            $status = \App\Enums\TicketStatus::from($request->validated('status'));
            $this->tickets->changeStatus($ticket, $status, $request->user());
        } catch (InvalidStatusTransitionException $exception) {
            return redirect()->back()->withErrors(['status' => $exception->getMessage()]);
        }

        return redirect()->back()->with('status', 'Status atualizado.');
    }

    public function destroy(Ticket $ticket): RedirectResponse
    {
        $this->authorize('delete', $ticket);

        $this->tickets->delete($ticket);

        return redirect()->route('tickets.index')->with('status', 'Chamado excluído.');
    }
}
