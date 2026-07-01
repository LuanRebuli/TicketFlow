<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_create_ticket(): void
    {
        $client = User::factory()->cliente()->create();

        $response = $this->actingAs($client)->post(route('tickets.store'), [
            'title' => 'Impressora não liga',
            'description' => 'A impressora do setor financeiro não liga.',
            'priority' => 'Alta',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'title' => 'Impressora não liga',
            'client_id' => $client->id,
            'status' => TicketStatus::Aberto->value,
        ]);
    }

    public function test_client_cannot_view_others_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($otherClient)->create();

        $this->actingAs($client)->get(route('tickets.show', $ticket))
            ->assertForbidden();
    }

    public function test_analyst_can_self_assign_via_route(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $response = $this->actingAs($analyst)->patch(route('tickets.assign', $ticket), [
            'analyst_id' => $analyst->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'analyst_id' => $analyst->id,
            'status' => TicketStatus::EmAndamento->value,
        ]);
    }

    public function test_manager_can_reassign_ticket_via_ajax_json(): void
    {
        $manager = User::factory()->gerente()->create();
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $response = $this->actingAs($manager)->patchJson(route('tickets.assign', $ticket), [
            'analyst_id' => $analyst->id,
        ]);

        $response->assertOk()->assertJson(['status' => 'ok']);
    }

    public function test_manager_can_reassign_ticket_to_any_analyst(): void
    {
        $manager = User::factory()->gerente()->create();
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst(null)->create();

        $response = $this->actingAs($manager)->patch(route('tickets.assign', $ticket), [
            'analyst_id' => $analyst->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'analyst_id' => $analyst->id,
        ]);
    }

    public function test_analyst_cannot_assign_ticket_that_already_has_analyst(): void
    {
        $analyst = User::factory()->analista()->create();
        $otherAnalyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($otherAnalyst)->create();

        $this->actingAs($analyst)->patch(route('tickets.assign', $ticket), [
            'analyst_id' => $analyst->id,
        ])->assertForbidden();
    }

    public function test_manager_can_unassign_ticket_via_drag_to_unassigned(): void
    {
        $manager = User::factory()->gerente()->create();
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->create();

        $response = $this->actingAs($manager)->patchJson(route('tickets.assign', $ticket), [
            'analyst_id' => null,
        ]);

        $response->assertOk();
        $this->assertDatabaseHas('tickets', [
            'id' => $ticket->id,
            'analyst_id' => null,
        ]);
    }

    public function test_analyst_cannot_unassign_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $ticket = Ticket::factory()->forAnalyst($analyst)->create();

        $this->actingAs($analyst)->patchJson(route('tickets.assign', $ticket), [
            'analyst_id' => null,
        ])->assertForbidden();
    }

    public function test_manager_can_delete_ticket(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->create();

        $this->actingAs($manager)->delete(route('tickets.destroy', $ticket))
            ->assertRedirect();

        $this->assertDatabaseMissing('tickets', ['id' => $ticket->id]);
    }

    public function test_client_cannot_delete_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $ticket = Ticket::factory()->forClient($client)->create();

        $this->actingAs($client)->delete(route('tickets.destroy', $ticket))
            ->assertForbidden();
    }
}
