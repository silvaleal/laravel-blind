<x-layouts.admin>
    <div class="w-full flex flex-col gap-6">

        @if (session('success'))
            <div class="rounded-xl border border-emerald-500/20 bg-emerald-500/10 px-4 py-3">
                <p class="text-sm {{ config('blind.ui.dark_success_color') }}">{{ session('success') }}</p>
            </div>
        @endif

        @if (session('error'))
            <div class="rounded-xl border border-red-500/20 bg-red-500/10 px-4 py-3">
                <p class="text-sm {{ config('blind.ui.dark_danger_color') }}">{{ session('error') }}</p>
            </div>
        @endif

        <header class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-semibold {{ config('blind.ui.dark_text_color') }}">Usuários</h1>
                <p class="mt-1 text-sm {{ config('blind.ui.dark_text_secondary_color') }}">
                    Gerencie as contas cadastradas na plataforma.
                </p>
            </div>
        </header>

        <section class="{{ config('blind.ui.card') }} !p-0">

            <form method="get" action="{{ route('admin.users.index') }}"
                class="grid gap-3 rounded-xl {{ config('blind.ui.dark_card_color') }} p-4 shadow-sm sm:grid-cols-2 lg:grid-cols-4">

                <div class="flex flex-col gap-1.5">
                    <label for="search" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                        Buscar
                    </label>

                    <input id="search" name="search" type="search"
                        value="{{ $filters['search'] ?? '' }}"
                        placeholder="Nome ou email"
                        class="w-full rounded-lg border {{ config('blind.ui.dark_input_border_color') }} {{ config('blind.ui.dark_input_color') }} px-3.5 py-2.5 text-sm {{ config('blind.ui.dark_input_text_color') }} {{ config('blind.ui.dark_placeholder_color') }} shadow-sm outline-none transition {{ config('blind.ui.dark_input_focus_color') }} focus:ring-2">
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="role" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                        Tipo
                    </label>

                    <select id="role" name="role"
                        class="w-full rounded-lg border {{ config('blind.ui.dark_input_border_color') }} {{ config('blind.ui.dark_input_color') }} px-3.5 py-2.5 text-sm {{ config('blind.ui.dark_input_text_color') }} shadow-sm outline-none transition {{ config('blind.ui.dark_input_focus_color') }} focus:ring-2">

                        <option value="">Todos</option>
                        <option value="user" @selected(($filters['role'] ?? '') === 'user')>Usuário</option>
                        <option value="admin" @selected(($filters['role'] ?? '') === 'admin')>Administrador</option>
                    </select>
                </div>

                <div class="flex flex-col gap-1.5">
                    <label for="status" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                        Situação
                    </label>

                    <select id="status" name="status"
                        class="w-full rounded-lg border {{ config('blind.ui.dark_input_border_color') }} {{ config('blind.ui.dark_input_color') }} px-3.5 py-2.5 text-sm {{ config('blind.ui.dark_input_text_color') }} shadow-sm outline-none transition {{ config('blind.ui.dark_input_focus_color') }} focus:ring-2">

                        <option value="active" @selected(($filters['status'] ?? 'active') === 'active')>Ativos</option>
                        <option value="trashed" @selected(($filters['status'] ?? '') === 'trashed')>Excluídos</option>
                        <option value="all" @selected(($filters['status'] ?? '') === 'all')>Todos</option>
                    </select>
                </div>

                <div class="flex items-end gap-2">
                    <button type="submit"
                        class="inline-flex flex-1 items-center justify-center rounded-lg {{ config('blind.ui.dark_button_color') }} px-4 py-2.5 text-sm font-semibold {{ config('blind.ui.dark_button_text_color') }} shadow-sm transition {{ config('blind.ui.dark_button_hover_color') }}">
                        Filtrar
                    </button>

                    @if (array_filter($filters))
                        <a href="{{ route('admin.users.index') }}"
                            class="inline-flex items-center justify-center rounded-lg border {{ config('blind.ui.dark_border_color') }} px-4 py-2.5 text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }} transition {{ config('blind.ui.dark_hover_color') }}">
                            Limpar
                        </a>
                    @endif
                </div>
            </form>

            <section class="overflow-hidden rounded-b-xl {{ config('blind.ui.dark_card_color') }} shadow-sm">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y {{ config('blind.ui.dark_divider_color') }} text-sm">

                        <thead class="{{ config('blind.ui.dark_table_header_color') }} text-left text-xs font-semibold uppercase tracking-wide {{ config('blind.ui.dark_text_muted_color') }}">
                            <tr>
                                <th class="px-5 py-3">Usuário</th>
                                <th class="px-5 py-3">Tipo</th>
                                <th class="px-5 py-3">Cadastro</th>
                                <th class="px-5 py-3 text-right">Ações</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y {{ config('blind.ui.dark_divider_color') }}">

                            @forelse ($users as $user)
                                <tr class="transition {{ config('blind.ui.dark_table_row_hover_color') }}">

                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center gap-2">

                                            <p class="font-medium {{ config('blind.ui.dark_text_color') }}">
                                                {{ $user->name }}
                                            </p>

                                            @if ($user->trashed())
                                                <span class="inline-flex items-center rounded-full bg-red-500/10 px-2.5 py-0.5 text-xs font-medium {{ config('blind.ui.dark_danger_color') }} ring-1 ring-inset ring-red-500/20">
                                                    Excluído
                                                </span>
                                            @endif

                                        </div>

                                        <p class="text-xs {{ config('blind.ui.dark_text_muted_color') }}">
                                            {{ $user->email }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        <x-ui.role-badge :role="$user->role" />
                                    </td>

                                    <td class="px-5 py-4 {{ config('blind.ui.dark_text_secondary_color') }}">
                                        {{ $user->created_at->format('d/m/Y') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex flex-wrap items-center justify-end gap-2">

                                            @if ($user->trashed())

                                                <form action="{{ route('admin.users.restore', $user) }}" method="post">
                                                    @csrf
                                                    @method('PATCH')

                                                    <button type="submit"
                                                        class="rounded-lg bg-emerald-500/10 px-3 py-1.5 text-xs font-semibold {{ config('blind.ui.dark_success_color') }} transition hover:bg-emerald-500/20">
                                                        Restaurar
                                                    </button>
                                                </form>

                                                <form action="{{ route('admin.users.force-delete', $user) }}"
                                                    method="post"
                                                    onsubmit="return confirm('Excluir permanentemente este usuário? Esta ação não pode ser desfeita.')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold {{ config('blind.ui.dark_danger_color') }} transition hover:bg-red-500/20">
                                                        Excluir permanentemente
                                                    </button>
                                                </form>

                                            @else

                                                <a href="{{ route('admin.users.edit', $user) }}"
                                                    class="rounded-lg border {{ config('blind.ui.dark_border_color') }} px-3 py-1.5 text-xs font-semibold {{ config('blind.ui.dark_link_color') }} transition {{ config('blind.ui.dark_hover_color') }}">
                                                    Editar
                                                </a>

                                                <form action="{{ route('admin.users.destroy', $user) }}" method="post"
                                                    onsubmit="return confirm('Excluir este usuário? Ele poderá ser restaurado depois.')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                        class="rounded-lg border border-red-500/20 bg-red-500/10 px-3 py-1.5 text-xs font-semibold {{ config('blind.ui.dark_danger_color') }} transition hover:bg-red-500/20">
                                                        Excluir
                                                    </button>
                                                </form>

                                            @endif

                                        </div>
                                    </td>

                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-10 text-center text-sm {{ config('blind.ui.dark_text_muted_color') }}">
                                        Nenhum usuário encontrado.
                                    </td>
                                </tr>
                            @endforelse

                        </tbody>
                    </table>
                </div>

                @if ($users->hasPages())
                    <div class="border-t {{ config('blind.ui.dark_divider_color') }} px-5 py-4">
                        {{ $users->links() }}
                    </div>
                @endif

            </section>
        </section>
    </div>
</x-layouts.admin>