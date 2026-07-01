<?php

namespace Database\Seeders;

use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        $client = User::factory()->cliente()->create([
            'name' => 'Ana Cliente',
            'email' => 'cliente@helpdesk.test',
        ]);

        $analyst = User::factory()->analista()->create([
            'name' => 'Bruno Analista',
            'email' => 'analista@helpdesk.test',
        ]);

        $secondAnalyst = User::factory()->analista()->create([
            'name' => 'Carla Analista',
            'email' => 'analista2@helpdesk.test',
        ]);

        User::factory()->gerente()->create([
            'name' => 'Diego Gerente',
            'email' => 'gerente@helpdesk.test',
        ]);

        $tickets = [
            Ticket::factory()->forClient($client)->forAnalyst(null)
                ->status(TicketStatus::Aberto)->priority(TicketPriority::Alta)
                ->create(['title' => 'Impressora do financeiro não liga']),

            Ticket::factory()->forClient($client)->forAnalyst($analyst)
                ->status(TicketStatus::EmAndamento)->priority(TicketPriority::Media)
                ->create(['title' => 'Sistema de vendas travando ao salvar pedido']),

            Ticket::factory()->forClient($client)->forAnalyst($analyst)
                ->status(TicketStatus::Resolvido)->priority(TicketPriority::Baixa)
                ->create(['title' => 'Solicitação de novo monitor']),

            Ticket::factory()->forClient($client)->forAnalyst($secondAnalyst)
                ->status(TicketStatus::EmAndamento)->priority(TicketPriority::Alta)
                ->create(['title' => 'VPN não conecta para acesso remoto']),

            Ticket::factory()->forClient($client)->forAnalyst(null)
                ->status(TicketStatus::Fechado)->priority(TicketPriority::Baixa)
                ->create(['title' => 'Troca de senha de e-mail corporativo']),
        ];

        foreach ($tickets as $ticket) {
            TicketComment::factory()->forTicket($ticket)->forUser($client)
                ->create(['comment' => 'Chamado aberto, aguardando análise inicial.']);

            if ($ticket->analyst_id) {
                TicketComment::factory()->forTicket($ticket)->forUser($ticket->analyst)
                    ->create(['comment' => 'Estamos verificando o problema, retornamos em breve.']);
            }
        }
    }
}
