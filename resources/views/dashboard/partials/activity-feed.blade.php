<div class="rounded-lg border border-ink-700 bg-ink-900 p-4">
    <h3 class="font-mono text-xs uppercase tracking-wide text-paper-400">Atividade Recente</h3>

    <ul class="mt-4 space-y-4">
        @forelse ($recentActivity as $audit)
            <li class="flex gap-3">
                <x-user-avatar :user="$audit->user" size="h-7 w-7 text-[10px]" />
                <div class="min-w-0 flex-1">
                    <p class="text-xs text-paper-400">
                        <span class="font-medium text-paper-100">{{ $audit->user?->name ?? 'Sistema' }}</span>
                        {{ $audit->humanReadable() }}
                    </p>
                    @if ($audit->auditable)
                        <a href="{{ route('tickets.show', $audit->auditable_id) }}" class="mt-1 inline-block truncate text-xs text-status-andamento hover:underline">
                            {{ $audit->auditable->title }}
                        </a>
                    @endif
                </div>
            </li>
        @empty
            <li class="text-sm text-paper-400 italic">Nenhuma atividade ainda.</li>
        @endforelse
    </ul>
</div>
