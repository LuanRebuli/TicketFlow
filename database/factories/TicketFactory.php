<?php

namespace Database\Factories;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TicketFactory extends Factory
{
    protected $model = Ticket::class;

    public function definition(): array
    {
        return [
            'title' => fake()->sentence(4),
            'description' => fake()->paragraph(),
            'status' => TicketStatus::Aberto,
            'priority' => TicketPriority::Media,
            'client_id' => User::factory()->cliente(),
            'analyst_id' => null,
        ];
    }

    public function forClient(User $client): static
    {
        return $this->state(fn () => ['client_id' => $client->id]);
    }

    public function forAnalyst(?User $analyst): static
    {
        return $this->state(fn () => ['analyst_id' => $analyst?->id]);
    }

    public function status(TicketStatus $status): static
    {
        return $this->state(fn () => ['status' => $status]);
    }

    public function priority(TicketPriority $priority): static
    {
        return $this->state(fn () => ['priority' => $priority]);
    }
}
