<?php

namespace Tests\Feature;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class TicketModelRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_ticket_uses_uuid_enums_and_relationships(): void
    {
        $client = User::factory()->cliente()->create();
        $analyst = User::factory()->analista()->create();

        $ticket = Ticket::factory()->forClient($client)->forAnalyst($analyst)->create([
            'status' => TicketStatus::EmAndamento,
            'priority' => TicketPriority::Alta,
        ]);

        $comment = TicketComment::factory()->forTicket($ticket)->forUser($client)->create();

        $this->assertTrue(Str::isUuid($ticket->id));
        $this->assertTrue(Str::isUuid($comment->id));
        $this->assertSame($client->id, $ticket->client->id);
        $this->assertSame($analyst->id, $ticket->analyst->id);
        $this->assertSame($ticket->id, $comment->ticket->id);
        $this->assertSame(TicketStatus::EmAndamento, $ticket->status);
        $this->assertSame(TicketPriority::Alta, $ticket->priority);
    }
}
