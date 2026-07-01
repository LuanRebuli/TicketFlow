<x-app-layout>
    <x-slot name="header">
        <h2 class="font-mono text-xl font-semibold text-paper-100">Visão Geral</h2>
        <p class="mt-1 text-sm text-paper-400">Bem-vindo, {{ auth()->user()->name }}.</p>
    </x-slot>

    <div class="max-w-2xl">
        <div class="rounded-lg border border-ink-700 bg-ink-900 p-6">
            <p class="text-sm text-paper-400">
                Acompanhe seus chamados na aba <span class="text-paper-100 font-medium">Chamados</span>.
                @can('create', \App\Models\Ticket::class)
                    Para abrir um novo chamado, use <span class="text-paper-100 font-medium">Abrir Chamado</span>.
                @endcan
                @if (auth()->user()->role === \App\Enums\UserRole::Gerente)
                    O board da equipe (drag-and-drop) fica em <span class="text-paper-100 font-medium">Board da Equipe</span>.
                @endif
            </p>
        </div>
    </div>
</x-app-layout>
