<?php

namespace App\Http\Controllers;

use App\Enums\UserRole;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\View\View;

class ManagerBoardController extends Controller
{
    public function __construct(
        private readonly TicketService $tickets,
    ) {
    }

    public function __invoke(): View
    {
        abort_unless(request()->user()->role === UserRole::Gerente, 403);

        return view('dashboard.manager', [
            'tickets' => $this->tickets->managerBoardTickets(),
            'analysts' => User::query()->where('role', UserRole::Analista)->get(),
            'recentActivity' => $this->tickets->recentActivity(),
        ]);
    }
}
