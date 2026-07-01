@php
    $unassigned = $tickets->whereNull('analyst_id');
    $byStatus = $tickets->countBy(fn ($t) => $t->status->value);
    $byPriority = $tickets->countBy(fn ($t) => $t->priority->value);
@endphp

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-mono text-xl font-semibold text-paper-100">Board da Equipe</h2>
        <p class="mt-1 text-sm text-paper-400">Arraste um card para reatribuir o analista.</p>
    </x-slot>

    <div id="board-status" class="mb-4 hidden rounded-md border px-4 py-3 text-sm"></div>

    <div class="mb-8 grid grid-cols-2 gap-4 sm:grid-cols-4 lg:grid-cols-7">
        @foreach (\App\Enums\TicketStatus::cases() as $status)
            <div class="rounded-lg border border-ink-700 bg-ink-900 p-4">
                <p class="font-mono text-2xl font-semibold text-paper-100">{{ $byStatus[$status->value] ?? 0 }}</p>
                <x-status-badge :status="$status" class="mt-2" />
            </div>
        @endforeach
        @foreach (\App\Enums\TicketPriority::cases() as $priority)
            <div class="rounded-lg border border-ink-700 bg-ink-900 p-4">
                <p class="font-mono text-2xl font-semibold text-paper-100">{{ $byPriority[$priority->value] ?? 0 }}</p>
                <x-priority-badge :priority="$priority" class="mt-2" />
            </div>
        @endforeach
    </div>

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[1fr_320px]">
        <div class="flex gap-4 overflow-x-auto pb-4">
            <div class="flex w-72 shrink-0 flex-col rounded-lg border border-dashed border-ink-700 bg-ink-900/40">
                <div class="border-b border-ink-700 px-4 py-3">
                    <p class="font-mono text-xs uppercase tracking-wide text-paper-400">Não atribuído</p>
                    <p class="text-xs text-paper-400">{{ $unassigned->count() }} chamado(s)</p>
                </div>
                <div class="board-column flex-1 space-y-3 p-3" data-analyst-id="">
                    @foreach ($unassigned as $ticket)
                        @include('dashboard.partials.board-card', ['ticket' => $ticket])
                    @endforeach
                </div>
            </div>

            @foreach ($analysts as $analyst)
                <div class="flex w-72 shrink-0 flex-col rounded-lg border border-ink-700 bg-ink-900">
                    <div class="flex items-center gap-2 border-b border-ink-700 px-4 py-3">
                        <x-user-avatar :user="$analyst" size="h-6 w-6 text-[10px]" />
                        <div class="min-w-0">
                            <p class="truncate text-sm font-medium text-paper-100">{{ $analyst->name }}</p>
                            <p class="text-xs text-paper-400">{{ $tickets->where('analyst_id', $analyst->id)->count() }} chamado(s)</p>
                        </div>
                    </div>
                    <div class="board-column flex-1 space-y-3 p-3" data-analyst-id="{{ $analyst->id }}">
                        @foreach ($tickets->where('analyst_id', $analyst->id) as $ticket)
                            @include('dashboard.partials.board-card', ['ticket' => $ticket])
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <aside class="lg:sticky lg:top-4 lg:self-start">
            @include('dashboard.partials.activity-feed')
        </aside>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const columns = document.querySelectorAll('.board-column');
            const statusBox = document.getElementById('board-status');
            const token = document.querySelector('meta[name="csrf-token"]').content;

            const showStatus = (message, isError = false) => {
                statusBox.textContent = message;
                statusBox.classList.remove('hidden', 'border-status-resolvido/30', 'bg-status-resolvido/10', 'text-status-resolvido', 'border-priority-alta/30', 'bg-priority-alta/10', 'text-priority-alta');
                statusBox.classList.add(...(isError
                    ? ['border-priority-alta/30', 'bg-priority-alta/10', 'text-priority-alta']
                    : ['border-status-resolvido/30', 'bg-status-resolvido/10', 'text-status-resolvido']));
            };

            columns.forEach((column) => {
                new Sortable(column, {
                    group: 'board',
                    animation: 150,
                    onEnd: async (event) => {
                        const ticketId = event.item.dataset.ticketId;
                        const analystId = event.to.dataset.analystId || null;

                        try {
                            const response = await fetch(`/tickets/${ticketId}/assign`, {
                                method: 'PATCH',
                                headers: {
                                    'Content-Type': 'application/json',
                                    'X-CSRF-TOKEN': token,
                                    Accept: 'application/json',
                                },
                                body: JSON.stringify({ analyst_id: analystId }),
                            });

                            if (!response.ok) {
                                throw new Error('Falha ao reatribuir chamado.');
                            }

                            showStatus('Chamado reatribuído com sucesso.');
                        } catch (error) {
                            event.from.insertBefore(event.item, event.from.children[event.oldIndex] ?? null);
                            showStatus(error.message, true);
                        }
                    },
                });
            });
        });
    </script>
    @endpush
</x-app-layout>
