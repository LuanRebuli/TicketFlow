<x-app-layout>
    <x-slot name="header">
        <div class="flex items-start justify-between gap-4">
            <div>
                <p class="font-mono text-xs text-paper-400">#{{ Str::limit($ticket->id, 8, '') }}</p>
                <h2 class="mt-1 font-mono text-xl font-semibold text-paper-100">{{ $ticket->title }}</h2>
                <div class="mt-2 flex items-center gap-2">
                    <x-status-badge :status="$ticket->status" />
                    <x-priority-badge :priority="$ticket->priority" />
                </div>
            </div>

            <div class="flex items-center gap-2">
                @can('changeStatus', $ticket)
                    @if ($ticket->status === \App\Enums\TicketStatus::Aberto)
                        <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\TicketStatus::EmAndamento->value }}" />
                            <button class="rounded-md bg-status-andamento px-3 py-2 text-sm font-medium text-ink-950 hover:opacity-90">Iniciar Atendimento</button>
                        </form>
                    @elseif ($ticket->status === \App\Enums\TicketStatus::EmAndamento)
                        <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\TicketStatus::Resolvido->value }}" />
                            <button class="rounded-md bg-status-resolvido px-3 py-2 text-sm font-medium text-ink-950 hover:opacity-90">Marcar Resolvido</button>
                        </form>
                    @elseif ($ticket->status === \App\Enums\TicketStatus::Resolvido)
                        <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\TicketStatus::EmAndamento->value }}" />
                            <button class="rounded-md border border-status-andamento/40 px-3 py-2 text-sm font-medium text-status-andamento hover:bg-status-andamento/10">Reabrir (Em Andamento)</button>
                        </form>
                        <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\TicketStatus::Aberto->value }}" />
                            <button class="rounded-md border border-status-aberto/40 px-3 py-2 text-sm font-medium text-status-aberto hover:bg-status-aberto/10">Reabrir (Aberto)</button>
                        </form>
                    @endif
                @endcan

                @can('close', $ticket)
                    @if ($ticket->status !== \App\Enums\TicketStatus::Fechado)
                        <form method="POST" action="{{ route('tickets.transition', $ticket) }}">
                            @csrf @method('PATCH')
                            <input type="hidden" name="status" value="{{ \App\Enums\TicketStatus::Fechado->value }}" />
                            <button class="rounded-md border border-ink-700 px-3 py-2 text-sm font-medium text-paper-400 hover:text-paper-100">Fechar Chamado</button>
                        </form>
                    @endif
                @endcan

                @can('delete', $ticket)
                    <form method="POST" action="{{ route('tickets.destroy', $ticket) }}" onsubmit="return confirm('Excluir este chamado permanentemente?');">
                        @csrf @method('DELETE')
                        <button class="rounded-md border border-priority-alta/40 px-3 py-2 text-sm font-medium text-priority-alta hover:bg-priority-alta/10">Excluir</button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    @if (session('status'))
        <div class="mb-6 rounded-md border border-status-resolvido/30 bg-status-resolvido/10 px-4 py-3 text-sm text-status-resolvido">
            {{ session('status') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
        <div class="lg:col-span-2 space-y-6">
            <div class="rounded-lg border border-ink-700 bg-ink-900 p-6">
                <h3 class="font-mono text-xs uppercase tracking-wide text-paper-400">Descrição</h3>
                <p class="mt-3 whitespace-pre-line text-sm text-paper-100">{{ $ticket->description }}</p>
            </div>

            <div class="rounded-lg border border-ink-700 bg-ink-900 p-6">
                <h3 class="font-mono text-xs uppercase tracking-wide text-paper-400">Comentários</h3>

                <div class="mt-4 space-y-4">
                    @forelse ($ticket->comments as $comment)
                        <div class="flex gap-3">
                            <x-user-avatar :user="$comment->user" size="h-8 w-8 text-xs" />
                            <div class="flex-1 rounded-md bg-ink-800 px-4 py-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm font-medium text-paper-100">{{ $comment->user->name }}</span>
                                    <span class="text-xs text-paper-400">{{ $comment->created_at->format('d/m/Y H:i') }}</span>
                                </div>
                                <p class="mt-1 whitespace-pre-line text-sm text-paper-400">{{ $comment->comment }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-paper-400 italic">Nenhum comentário ainda.</p>
                    @endforelse
                </div>

                @can('comment', $ticket)
                    <form method="POST" action="{{ route('tickets.comments.store', $ticket) }}" class="mt-6">
                        @csrf
                        <textarea name="comment" rows="3" required placeholder="Escreva uma resposta..."
                                  class="block w-full rounded-md border-ink-700 bg-ink-800 text-paper-100 placeholder:text-paper-400 focus:border-status-andamento focus:ring-status-andamento"></textarea>
                        <x-input-error :messages="$errors->get('comment')" class="mt-2" />
                        <div class="mt-3 flex justify-end">
                            <button type="submit" class="rounded-md bg-status-andamento px-4 py-2 text-sm font-medium text-ink-950 hover:opacity-90">Comentar</button>
                        </div>
                    </form>
                @endcan
            </div>
        </div>

        <div class="space-y-6">
            <div class="rounded-lg border border-ink-700 bg-ink-900 p-6">
                <h3 class="font-mono text-xs uppercase tracking-wide text-paper-400">Envolvidos</h3>
                <div class="mt-4 space-y-4">
                    <div class="flex items-center gap-3">
                        <x-user-avatar :user="$ticket->client" />
                        <div>
                            <p class="text-sm font-medium text-paper-100">{{ $ticket->client->name }}</p>
                            <p class="text-xs text-paper-400">Cliente</p>
                        </div>
                    </div>
                    <div class="flex items-center gap-3">
                        @if ($ticket->analyst)
                            <x-user-avatar :user="$ticket->analyst" />
                            <div>
                                <p class="text-sm font-medium text-paper-100">{{ $ticket->analyst->name }}</p>
                                <p class="text-xs text-paper-400">Analista</p>
                            </div>
                        @else
                            <span class="flex h-8 w-8 items-center justify-center rounded-full border border-dashed border-ink-700 text-paper-400">?</span>
                            <p class="text-sm text-paper-400 italic">Sem analista atribuído</p>
                        @endif
                    </div>
                </div>

                @can('assignAnalyst', $ticket)
                    @if (auth()->user()->role === \App\Enums\UserRole::Analista && $ticket->analyst_id === null)
                        <form method="POST" action="{{ route('tickets.assign', $ticket) }}" class="mt-4">
                            @csrf @method('PATCH')
                            <input type="hidden" name="analyst_id" value="{{ auth()->id() }}" />
                            <button class="w-full rounded-md border border-status-andamento/40 px-3 py-2 text-sm font-medium text-status-andamento hover:bg-status-andamento/10">
                                Puxar para mim
                            </button>
                        </form>
                    @endif
                @endcan
            </div>

            @if ($ticket->audits->isNotEmpty())
                <div class="rounded-lg border border-ink-700 bg-ink-900 p-6">
                    <h3 class="font-mono text-xs uppercase tracking-wide text-paper-400">Histórico de Eventos</h3>
                    <ul class="mt-4 space-y-3">
                        @foreach ($ticket->audits->sortByDesc('created_at') as $audit)
                            <li class="text-xs text-paper-400">
                                <span class="text-paper-100">{{ $audit->user?->name ?? 'Sistema' }}</span>
                                {{ $audit->humanReadable() }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
