<x-layouts.admin>
    <div class="w-full flex flex-col gap-6">

        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold {{ config('blind.ui.dark_text_color') }}">Painel administrativo</h1>
                <p class="mt-1 text-sm {{ config('blind.ui.dark_text_secondary_color') }}">Visão geral dos usuários e da plataforma.</p>
            </div>
        </header>

        <section class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <div class="{{ config('blind.ui.card') }}">
                <p class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">Total de usuários</p>
                <p class="mt-2 text-3xl font-semibold {{ config('blind.ui.dark_text_color') }}">{{ $stats['total'] }}</p>
                <p class="mt-1 text-xs {{ config('blind.ui.dark_text_secondary_color') }}">{{ $stats['trashed'] }} excluído(s)</p>
            </div>

        </section>

    </div>
</x-layouts.admin>
