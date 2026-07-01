@props(['priority'])

@php
    $colors = [
        'Baixa' => 'bg-priority-baixa/15 text-priority-baixa ring-priority-baixa/30',
        'Média' => 'bg-priority-media/15 text-priority-media ring-priority-media/30',
        'Alta' => 'bg-priority-alta/15 text-priority-alta ring-priority-alta/30',
    ];
    $value = $priority instanceof \App\Enums\TicketPriority ? $priority->value : $priority;
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-2.5 py-1 text-xs font-medium font-mono ring-1 ring-inset ' . ($colors[$value] ?? '')]) }}>
    {{ $value }}
</span>
