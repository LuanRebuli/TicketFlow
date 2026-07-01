<div class="cursor-grab rounded-md border border-ink-700 bg-ink-800 p-3 active:cursor-grabbing" data-ticket-id="{{ $ticket->id }}">
    <a href="{{ route('tickets.show', $ticket) }}" class="block text-sm font-medium text-paper-100 hover:text-status-andamento">
        {{ Str::limit($ticket->title, 40) }}
    </a>
    <div class="mt-2 flex items-center gap-2">
        <x-priority-badge :priority="$ticket->priority" />
        <x-status-badge :status="$ticket->status" />
    </div>
</div>
