<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ManagerBoardTest extends TestCase
{
    use RefreshDatabase;

    public function test_manager_can_view_board(): void
    {
        $manager = User::factory()->gerente()->create();
        Ticket::factory()->count(2)->create();

        $this->actingAs($manager)->get(route('manager.board'))
            ->assertOk()
            ->assertViewIs('dashboard.manager')
            ->assertViewHas('tickets')
            ->assertViewHas('analysts');
    }

    public function test_client_cannot_view_board(): void
    {
        $client = User::factory()->cliente()->create();

        $this->actingAs($client)->get(route('manager.board'))
            ->assertForbidden();
    }

    public function test_analyst_cannot_view_board(): void
    {
        $analyst = User::factory()->analista()->create();

        $this->actingAs($analyst)->get(route('manager.board'))
            ->assertForbidden();
    }
}
