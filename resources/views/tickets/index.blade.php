<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="font-mono text-xl font-semibold text-paper-100">Chamados</h2>
                <p class="mt-1 text-sm text-paper-400">{{ $tickets->count() }} chamado(s) visível(is) para você.</p>
            </div>
            @can('create', \App\Models\Ticket::class)
                <a href="{{ route('tickets.create') }}" class="rounded-md bg-status-andamento px-4 py-2 text-sm font-medium text-ink-950 hover:opacity-90">
                    + Abrir Chamado
                </a>
            @endcan
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-md border border-status-resolvido/30 bg-status-resolvido/10 px-4 py-3 text-sm text-status-resolvido">
            {{ session('status') }}
        </div>
    @endif

    <div class="overflow-hidden rounded-lg border border-ink-700">
        <table class="min-w-full divide-y divide-ink-700">
            <thead class="bg-ink-900">
                <tr class="text-left text-xs font-mono uppercase tracking-wide text-paper-400">
                    <th class="px-4 py-3">Título</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Prioridade</th>
                    <th class="px-4 py-3">Cliente</th>
                    <th class="px-4 py-3">Analista</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-700 bg-ink-900/40">
                @forelse ($tickets as $ticket)
                    <tr class="hover:bg-ink-800/60">
                        <td class="px-4 py-3">
                            <a href="{{ route('tickets.show', $ticket) }}" class="font-medium text-paper-100 hover:text-status-andamento">
                                {{ $ticket->title }}
                            </a>
                        </td>
                        <td class="px-4 py-3"><x-status-badge :status="$ticket->status" /></td>
                        <td class="px-4 py-3"><x-priority-badge :priority="$ticket->priority" /></td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <x-user-avatar :user="$ticket->client" size="h-6 w-6 text-[10px]" />
                                <span class="text-sm text-paper-400">{{ $ticket->client->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3">
                            @if ($ticket->analyst)
                                <div class="flex items-center gap-2">
                                    <x-user-avatar :user="$ticket->analyst" size="h-6 w-6 text-[10px]" />
                                    <span class="text-sm text-paper-400">{{ $ticket->analyst->name }}</span>
                                </div>
                            @else
                                <span class="text-sm text-paper-400 italic">Não atribuído</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('tickets.show', $ticket) }}" class="text-sm text-status-andamento hover:underline">Ver →</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-sm text-paper-400">Nenhum chamado por aqui ainda.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>
