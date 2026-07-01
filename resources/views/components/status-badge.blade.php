@props(['status'])

@php
    $colors = [
        'Aberto' => 'bg-status-aberto/15 text-status-aberto ring-status-aberto/30',
        'Em Andamento' => 'bg-status-andamento/15 text-status-andamento ring-status-andamento/30',
        'Resolvido' => 'bg-status-resolvido/15 text-status-resolvido ring-status-resolvido/30',
        'Fechado' => 'bg-status-fechado/15 text-status-fechado ring-status-fechado/30',
    ];
    $dot = [
        'Aberto' => 'bg-status-aberto',
        'Em Andamento' => 'bg-status-andamento',
        'Resolvido' => 'bg-status-resolvido',
        'Fechado' => 'bg-status-fechado',
    ];
    $value = $status instanceof \App\Enums\TicketStatus ? $status->value : $status;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-xs font-medium font-mono ring-1 ring-inset ' . ($colors[$value] ?? '')]) }}>
    <span class="h-1.5 w-1.5 rounded-full {{ $dot[$value] ?? '' }}"></span>
    {{ $value }}
</span>
