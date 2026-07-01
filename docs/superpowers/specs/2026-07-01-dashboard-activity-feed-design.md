# Feed de Atividade Recente — Dashboard do Gerente

## Contexto

O board do gerente (`ManagerBoardController` → `dashboard.manager` view) já exibe o kanban de tickets por analista. O histórico de auditoria por ticket individual já existe (`tickets/show.blade.php`, usando `Audit::humanReadable()`). Falta um feed de atividade recente agregando eventos de todos os tickets, visível diretamente no dashboard do gerente.

## Escopo

- Feed lista as últimas 20 audits do sistema (todos os tickets, não só os do board atual).
- Fica em coluna lateral fixa (sticky) ao lado do board.
- Reaproveita `Audit::humanReadable()` já existente — sem duplicar lógica de formatação.
- Fora de escopo: paginação do feed, filtros, real-time updates, alteração do histórico por ticket (já pronto).

## Arquitetura

### `TicketService::recentActivity(int $limit = 20): Collection`

```php
public function recentActivity(int $limit = 20): Collection
{
    return Audit::query()
        ->with(['user', 'auditable'])
        ->latest()
        ->limit($limit)
        ->get();
}
```

Eager load de `user` (quem fez a ação) e `auditable` (o ticket, pra permitir link e checar se ainda existe).

### `ManagerBoardController`

Adiciona `recentActivity` ao array passado pra view:

```php
return view('dashboard.manager', [
    'tickets' => $this->tickets->managerBoardTickets(),
    'analysts' => User::query()->where('role', UserRole::Analista)->get(),
    'recentActivity' => $this->tickets->recentActivity(),
]);
```

### View: `resources/views/dashboard/partials/activity-feed.blade.php`

Partial novo. Cada item do feed mostra:
- Avatar do usuário (`x-user-avatar`)
- Nome do usuário (ou "Sistema" se null)
- Texto de `$audit->humanReadable()`
- Link pro ticket via `route('tickets.show', $audit->auditable_id)`, só se `$audit->auditable` não for null

Feed vazio mostra "Nenhuma atividade ainda."

### `manager.blade.php`

Layout muda de:
```
<div class="flex gap-4 overflow-x-auto pb-4"> <!-- board --> </div>
```
para grid com sidebar fixa:
```
<div class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-6">
    <div class="overflow-x-auto"> <!-- board, como já é --> </div>
    <aside class="sticky top-4 self-start"> @include activity-feed </aside>
</div>
```

## Edge cases

- Audit cujo `auditable` foi deletado (ticket excluído): `humanReadable()` já não depende de acessar o ticket diretamente, mas o link do feed deve checar `$audit->auditable !== null` antes de gerar a rota — senão quebra com ticket inexistente.
- Feed vazio (sistema novo, sem eventos): mensagem de estado vazio.

## Testes

- **Unit** (`TicketServiceTest`): `recentActivity()` retorna no máximo `$limit` registros, ordenados por `created_at` desc.
- **Feature** (`ManagerBoardControllerTest`): resposta da rota `/board` inclui `recentActivity` na view, e renderiza o feed HTML.
