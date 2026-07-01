<?php

namespace Tests\Unit;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Audit;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuditHumanReadableTest extends TestCase
{
    use RefreshDatabase;

    public function test_created_event_is_translated_to_pt_br(): void
    {
        $ticket = Ticket::factory()->create();

        $audit = new Audit([
            'event' => 'created',
            'new_values' => [],
            'old_values' => [],
        ]);
        $audit->auditable_id = $ticket->id;
        $audit->auditable_type = Ticket::class;
        $audit->created_at = now();

        $this->assertStringContainsString('abriu o chamado em', $audit->humanReadable());
    }

    public function test_status_change_is_translated_to_pt_br(): void
    {
        $ticket = Ticket::factory()->create();

        $audit = new Audit([
            'event' => 'updated',
            'old_values' => ['status' => TicketStatus::Aberto->value],
            'new_values' => ['status' => TicketStatus::Resolvido->value],
        ]);
        $audit->created_at = now();

        $this->assertStringContainsString("alterou o status para 'Resolvido'", $audit->humanReadable());
    }

    public function test_analyst_change_resolves_user_name(): void
    {
        $analyst = User::factory()->analista()->create(['name' => 'João Silva']);

        $audit = new Audit([
            'event' => 'updated',
            'old_values' => ['analyst_id' => null],
            'new_values' => ['analyst_id' => $analyst->id],
        ]);
        $audit->created_at = now();

        $this->assertStringContainsString("alterou o analista para 'João Silva'", $audit->humanReadable());
    }
}
