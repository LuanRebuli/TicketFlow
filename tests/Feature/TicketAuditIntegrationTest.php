<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAuditIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_status_change_via_route_creates_audit_record(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->status(TicketStatus::Aberto)->create();

        $this->actingAs($analyst)->patch(route('tickets.transition', $ticket), [
            'status' => TicketStatus::EmAndamento->value,
        ]);

        $this->assertDatabaseHas('audits', [
            'auditable_id' => $ticket->id,
            'auditable_type' => Ticket::class,
            'event' => 'updated',
        ]);

        $ticket->refresh();
        $this->assertTrue($ticket->audits->isNotEmpty());
        $this->assertStringContainsString("alterou o status para 'Em Andamento'", $ticket->audits->last()->humanReadable());
    }
}
