@php
    $navLink = fn (string $route, string $label, string $icon) => [
        'active' => request()->routeIs($route.'*'),
        'href' => route($route),
        'label' => $label,
        'icon' => $icon,
    ];
@endphp

<aside x-data="{ open: false }" class="w-64 shrink-0 border-r border-ink-700 bg-ink-900 flex flex-col">
    <div class="flex items-center gap-2 px-6 py-5 border-b border-ink-700">
        <span class="h-2.5 w-2.5 rounded-full bg-status-andamento"></span>
        <span class="font-mono font-semibold tracking-tight text-paper-100">Helpdesk</span>
    </div>

    <nav class="flex-1 px-3 py-6 space-y-1">
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('dashboard') ? 'bg-ink-700 text-paper-100' : 'text-paper-400 hover:bg-ink-800 hover:text-paper-100' }}">
            <span class="font-mono text-xs">01</span> Visão Geral
        </a>

        <a href="{{ route('tickets.index') }}"
           class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('tickets.index') || request()->routeIs('tickets.show') ? 'bg-ink-700 text-paper-100' : 'text-paper-400 hover:bg-ink-800 hover:text-paper-100' }}">
            <span class="font-mono text-xs">02</span> Chamados
        </a>

        @can('create', \App\Models\Ticket::class)
            <a href="{{ route('tickets.create') }}"
               class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('tickets.create') ? 'bg-ink-700 text-paper-100' : 'text-paper-400 hover:bg-ink-800 hover:text-paper-100' }}">
                <span class="font-mono text-xs">03</span> Abrir Chamado
            </a>
        @endcan

        @if (auth()->user()->role === \App\Enums\UserRole::Gerente)
            <a href="{{ route('manager.board') }}"
               class="flex items-center gap-3 rounded-md px-3 py-2 text-sm font-medium transition-colors {{ request()->routeIs('manager.board') ? 'bg-ink-700 text-paper-100' : 'text-paper-400 hover:bg-ink-800 hover:text-paper-100' }}">
                <span class="font-mono text-xs">04</span> Board da Equipe
            </a>
        @endif
    </nav>

    <div class="border-t border-ink-700 p-3">
        <div class="relative">
            <button @click="open = !open" @click.outside="open = false" class="flex w-full items-center gap-3 rounded-md px-3 py-2 text-left hover:bg-ink-800">
                <x-user-avatar :user="auth()->user()" />
                <span class="min-w-0 flex-1">
                    <span class="block truncate text-sm font-medium text-paper-100">{{ auth()->user()->name }}</span>
                    <span class="block truncate text-xs text-paper-400">{{ auth()->user()->role->label() }}</span>
                </span>
            </button>

            <div x-show="open" x-cloak class="absolute bottom-full left-0 mb-2 w-full rounded-md border border-ink-700 bg-ink-800 py-1 shadow-lg">
                <a href="{{ route('profile.edit') }}" class="block px-3 py-2 text-sm text-paper-400 hover:bg-ink-700 hover:text-paper-100">Perfil</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="block w-full px-3 py-2 text-left text-sm text-paper-400 hover:bg-ink-700 hover:text-paper-100">Sair</button>
                </form>
            </div>
        </div>
    </div>
</aside>
