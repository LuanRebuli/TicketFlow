<x-app-layout>
    <x-slot name="header">
        <h2 class="font-mono text-xl font-semibold text-paper-100">Abrir Chamado</h2>
        <p class="mt-1 text-sm text-paper-400">Descreva o problema com o máximo de detalhe possível.</p>
    </x-slot>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('tickets.store') }}" class="space-y-6 rounded-lg border border-ink-700 bg-ink-900 p-6">
            @csrf

            <div>
                <x-input-label for="title" value="Título" class="text-paper-400" />
                <input id="title" name="title" type="text" value="{{ old('title') }}" required
                       class="mt-1 block w-full rounded-md border-ink-700 bg-ink-800 text-paper-100 focus:border-status-andamento focus:ring-status-andamento" />
                <x-input-error :messages="$errors->get('title')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="description" value="Descrição" class="text-paper-400" />
                <textarea id="description" name="description" rows="5" required
                          class="mt-1 block w-full rounded-md border-ink-700 bg-ink-800 text-paper-100 focus:border-status-andamento focus:ring-status-andamento">{{ old('description') }}</textarea>
                <x-input-error :messages="$errors->get('description')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="priority" value="Prioridade" class="text-paper-400" />
                <select id="priority" name="priority" required
                        class="mt-1 block w-full rounded-md border-ink-700 bg-ink-800 text-paper-100 focus:border-status-andamento focus:ring-status-andamento">
                    @foreach (\App\Enums\TicketPriority::cases() as $priority)
                        <option value="{{ $priority->value }}" @selected(old('priority') === $priority->value || (! old('priority') && $priority->name === 'Media'))>
                            {{ $priority->label() }}
                        </option>
                    @endforeach
                </select>
                <x-input-error :messages="$errors->get('priority')" class="mt-2" />
            </div>

            <div class="flex justify-end gap-3">
                <a href="{{ route('tickets.index') }}" class="rounded-md px-4 py-2 text-sm font-medium text-paper-400 hover:text-paper-100">Cancelar</a>
                <button type="submit" class="rounded-md bg-status-andamento px-4 py-2 text-sm font-medium text-ink-950 hover:opacity-90">
                    Abrir Chamado
                </button>
            </div>
        </form>
    </div>
</x-app-layout>
