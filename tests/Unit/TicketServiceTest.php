<?php

namespace Tests\Unit;

use App\Enums\TicketStatus;
use App\Exceptions\InvalidStatusTransitionException;
use App\Exceptions\TicketAssignmentException;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_analyst_can_self_assign_unassigned_open_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $updated = app(TicketService::class)->selfAssign($ticket, $analyst);

        $this->assertSame($analyst->id, $updated->analyst_id);
        $this->assertSame(TicketStatus::EmAndamento, $updated->status);
    }

    public function test_analyst_cannot_self_assign_ticket_that_already_has_analyst(): void
    {
        $assigned = User::factory()->analista()->create();
        $other = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($assigned)->create();

        $this->expectException(TicketAssignmentException::class);

        app(TicketService::class)->selfAssign($ticket, $other);
    }

    public function test_closed_ticket_is_terminal(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->status(TicketStatus::Fechado)->create();

        $this->expectException(InvalidStatusTransitionException::class);

        app(TicketService::class)->changeStatus($ticket, TicketStatus::Aberto, $manager);
    }

    public function test_assigned_analyst_can_resolve_in_progress_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()
            ->forAnalyst($analyst)
            ->status(TicketStatus::EmAndamento)
            ->create();

        $updated = app(TicketService::class)->changeStatus($ticket, TicketStatus::Resolvido, $analyst);

        $this->assertSame(TicketStatus::Resolvido, $updated->status);
    }

    public function test_assigned_analyst_can_reopen_resolved_ticket_to_em_andamento(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->status(TicketStatus::Resolvido)->create();

        $updated = app(TicketService::class)->changeStatus($ticket, TicketStatus::EmAndamento, $analyst);

        $this->assertSame(TicketStatus::EmAndamento, $updated->status);
    }

    public function test_assigned_analyst_can_reopen_resolved_ticket_to_aberto(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->status(TicketStatus::Resolvido)->create();

        $updated = app(TicketService::class)->changeStatus($ticket, TicketStatus::Aberto, $analyst);

        $this->assertSame(TicketStatus::Aberto, $updated->status);
    }

    public function test_manager_can_reopen_resolved_ticket_to_em_andamento(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->status(TicketStatus::Resolvido)->create();

        $updated = app(TicketService::class)->changeStatus($ticket, TicketStatus::EmAndamento, $manager);

        $this->assertSame(TicketStatus::EmAndamento, $updated->status);
    }

    public function test_unrelated_analyst_cannot_reopen_resolved_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $other = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($other)->status(TicketStatus::Resolvido)->create();

        $this->expectException(InvalidStatusTransitionException::class);

        app(TicketService::class)->changeStatus($ticket, TicketStatus::EmAndamento, $analyst);
    }

    public function test_recent_activity_returns_audits_ordered_by_newest_first(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->status(TicketStatus::Aberto)->create();

        $ticket->update(['status' => TicketStatus::EmAndamento]);
        $ticket->update(['status' => TicketStatus::Resolvido]);

        $activity = app(TicketService::class)->recentActivity();

        $this->assertGreaterThanOrEqual(3, $activity->count());
        $this->assertTrue(
            $activity->first()->created_at->gte($activity->last()->created_at)
        );
    }

    public function test_recent_activity_respects_limit(): void
    {
        $ticket = Ticket::factory()->status(TicketStatus::Aberto)->create();
        $ticket->update(['status' => TicketStatus::EmAndamento]);
        $ticket->update(['status' => TicketStatus::Resolvido]);
        $ticket->update(['status' => TicketStatus::EmAndamento]);

        $activity = app(TicketService::class)->recentActivity(limit: 2);

        $this->assertCount(2, $activity);
    }
}
