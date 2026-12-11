<x-layouts.admin>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">
                Painel administrativo
            </h1>
            <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                Gestão da plataforma.
            </p>
        </div>

        <span class="text-xs px-3 py-2 rounded-lg bg-zinc-800 border border-white/5 text-zinc-300">
            Visão geral
        </span>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">
        <x-partials.card title="Total de usuários" text="{{ $stats['total'] }} Ativos" bottom="Ver usuários"
            href="{{ route('admin.users.index') }}" description="{{ $stats['trashed'] }} Excluidos">
            <x-ui.icon-user />
        </x-partials.card>
    </div>

</x-layouts.admin>
