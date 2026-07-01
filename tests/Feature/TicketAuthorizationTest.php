<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_client_can_view_only_own_ticket(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $ownTicket = Ticket::factory()->forClient($client)->create();
        $otherTicket = Ticket::factory()->forClient($otherClient)->create();

        $this->assertTrue($client->can('view', $ownTicket));
        $this->assertFalse($client->can('view', $otherTicket));
    }

    public function test_manager_can_delete_and_assign_any_ticket(): void
    {
        $manager = User::factory()->gerente()->create();
        $ticket = Ticket::factory()->create();

        $this->assertTrue($manager->can('delete', $ticket));
        $this->assertTrue($manager->can('assignAnalyst', $ticket));
    }

    public function test_analyst_can_self_assign_only_unassigned_ticket(): void
    {
        $analyst = User::factory()->analista()->create();
        $assigned = User::factory()->analista()->create();
        $unassignedTicket = Ticket::factory()->forAnalyst(null)->create();
        $assignedTicket = Ticket::factory()->forAnalyst($assigned)->create();

        $this->assertTrue($analyst->can('assignAnalyst', $unassignedTicket));
        $this->assertFalse($analyst->can('assignAnalyst', $assignedTicket));
    }
}
