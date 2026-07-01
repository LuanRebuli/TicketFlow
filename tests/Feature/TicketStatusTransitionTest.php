<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketStatusTransitionTest extends TestCase
{
    use RefreshDatabase;

    public function test_assigned_analyst_can_move_ticket_to_em_andamento(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->status(TicketStatus::Aberto)->create();

        $response = $this->actingAs($analyst)->patch(route('tickets.transition', $ticket), [
            'status' => TicketStatus::EmAndamento->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::EmAndamento->value,
        ]);
    }

    public function test_client_can_close_own_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($client)->status(TicketStatus::Resolvido)->create();

        $response = $this->actingAs($client)->patch(route('tickets.transition', $ticket), [
            'status' => TicketStatus::Fechado->value,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::Fechado->value,
        ]);
    }

    public function test_invalid_transition_is_rejected(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->status(TicketStatus::Fechado)->create();

        $response = $this->actingAs($manager)->patch(route('tickets.transition', $ticket), [
            'status' => TicketStatus::Aberto->value,
        ]);

        $response->assertSessionHasErrors();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'status' => TicketStatus::Fechado->value,
        ]);
    }
}
