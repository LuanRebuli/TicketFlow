<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use App\Repositories\Contracts\TicketRepositoryInterface;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TicketRepositoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_repository_filters_tickets_by_user_role(): void
    {
        $client = User::factory()->cliente()->create();
        $otherClient = User::factory()->cliente()->create();
        $analyst = User::factory()->analista()->create();
        $anotherAnalyst = User::factory()->analista()->create();
        $manager = User::factory()->gerente()->create();

        $clientTicket = Ticket::factory()->forClient($client)->create();
        $otherTicket = Ticket::factory()->forClient($otherClient)->forAnalyst($anotherAnalyst)->create();
        $assignedTicket = Ticket::factory()->forClient($otherClient)->forAnalyst($analyst)->create();
        $unassignedTicket = Ticket::factory()->forClient($otherClient)->forAnalyst(null)->create();

        $repository = app(TicketRepositoryInterface::class);

        $this->assertTrue($repository->getTicketsByRole($client)->pluck('id')->contains($clientTicket->id));
        $this->assertFalse($repository->getTicketsByRole($client)->pluck('id')->contains($otherTicket->id));

        $analystIds = $repository->getTicketsByRole($analyst)->pluck('id');
        $this->assertTrue($analystIds->contains($assignedTicket->id));
        $this->assertTrue($analystIds->contains($unassignedTicket->id));
        $this->assertFalse($analystIds->contains($otherTicket->id));

        $this->assertCount(4, $repository->getTicketsByRole($manager));
    }
}
