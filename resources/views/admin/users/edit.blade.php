<x-layouts.admin>
    <div class="w-full flex flex-col gap-6">

        <header>
            <a href="{{ route('admin.users.index') }}"
                class="text-sm font-medium {{ config('blind.ui.dark_link_color') }} transition {{ config('blind.ui.dark_link_hover_color') }}">
                &larr; Voltar para usuários
            </a>

            <div class="mt-2 flex flex-wrap items-center gap-3">
                <h1 class="text-2xl font-semibold {{ config('blind.ui.dark_text_color') }}">
                    Editar usuário
                </h1>

                <x-ui.role-badge :role="$user->role" />
            </div>

            <p class="mt-1 text-sm {{ config('blind.ui.dark_text_secondary_color') }}">
                {{ $user->email }}
            </p>
        </header>

        @if ($errors->any())
            <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3">
                <p class="text-sm {{ config('blind.ui.dark_danger_color') }}">
                    Verifique os campos destacados e tente novamente.
                </p>
            </div>
        @endif

        @include('admin.users._form', [
            'user' => $user,
            'action' => route('admin.users.update', $user),
            'method' => 'PUT',
            'submitLabel' => 'Salvar alterações',
        ])

    </div>
</x-layouts.admin>