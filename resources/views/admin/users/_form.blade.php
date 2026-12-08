@php
    $user = $user ?? null;
    $method = $method ?? 'POST';

    $inputBase = 'w-full rounded-lg border px-3.5 py-2.5 text-sm shadow-sm outline-none transition focus:ring-2';

    $inputNormal =
        config('blind.ui.dark_input_border_color') .
        ' ' .
        config('blind.ui.dark_input_color') .
        ' ' .
        config('blind.ui.dark_input_text_color') .
        ' ' .
        config('blind.ui.dark_placeholder_color') .
        ' ' .
        config('blind.ui.dark_input_focus_color');

    $inputError = 'border-red-500 focus:border-red-500 focus:ring-red-500/30';
@endphp

<form action="{{ $action }}" method="post"
    class="flex flex-col gap-5 rounded-2xl border {{ config('blind.ui.dark_border_color') }} {{ config('blind.ui.dark_card_color') }} p-6 shadow-sm">
    @csrf
    @csrf

    @if ($method !== 'POST')
        @method($method)
    @endif

    <div class="grid gap-4 sm:grid-cols-2">

        <div class="flex flex-col gap-1.5">
            <label for="name" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                Nome
            </label>

            <input id="name" name="name" type="text" value="{{ old('name', $user?->name) }}"
                placeholder="Nome completo" autocomplete="name" required
                class="{{ $inputBase }} @error('name') {{ $inputError }} @else {{ $inputNormal }} @enderror">

            @error('name')
                <p class="text-xs {{ config('blind.ui.dark_danger_color') }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="email" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                Email
            </label>

            <input id="email" name="email" type="email" value="{{ old('email', $user?->email) }}"
                placeholder="voce@exemplo.com" autocomplete="email" required
                class="{{ $inputBase }} @error('email') {{ $inputError }} @else {{ $inputNormal }} @enderror">

            @error('email')
                <p class="text-xs {{ config('blind.ui.dark_danger_color') }}">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <div class="flex flex-col gap-1.5">
        <label for="role" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
            Tipo de conta
        </label>

        <select id="role" name="role" required
            class="{{ $inputBase }} {{ config('blind.ui.dark_input_color') }} {{ config('blind.ui.dark_input_text_color') }} @error('role') {{ $inputError }} @else {{ config('blind.ui.dark_input_border_color') }} {{ config('blind.ui.dark_input_focus_color') }} @enderror">

            <option value="user" @selected(old('role', $user?->role ?? 'user') === 'user')>
                Usuário
            </option>

            <option value="admin" @selected(old('role', $user?->role ?? 'user') === 'admin')>
                Administrador
            </option>
        </select>

        @error('role')
            <p class="text-xs {{ config('blind.ui.dark_danger_color') }}">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid gap-4 sm:grid-cols-2">

        <div class="flex flex-col gap-1.5">
            <label for="password" class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                {{ $user ? 'Nova senha' : 'Senha' }}
            </label>

            <input id="password" name="password" type="password"
                placeholder="{{ $user ? 'Deixe vazio para manter' : 'Crie uma senha' }}" autocomplete="new-password"
                @required(!$user)
                class="{{ $inputBase }} @error('password') {{ $inputError }} @else {{ $inputNormal }} @enderror">

            @error('password')
                <p class="text-xs {{ config('blind.ui.dark_danger_color') }}">{{ $message }}</p>
            @enderror
        </div>

        <div class="flex flex-col gap-1.5">
            <label for="password_confirmation"
                class="text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }}">
                Confirmar senha
            </label>

            <input id="password_confirmation" name="password_confirmation" type="password" placeholder="Repita a senha"
                autocomplete="new-password" @required(!$user) class="{{ $inputBase }} {{ $inputNormal }}">
        </div>

    </div>

    @if ($user)
        <p
            class="rounded-lg {{ config('blind.ui.dark_hover_color') }} px-4 py-3 text-xs {{ config('blind.ui.dark_text_muted_color') }}">
            Preencha a senha apenas se desejar redefini-la. A senha atual será mantida caso o campo fique vazio.
        </p>
    @endif

    <div
        class="flex flex-col-reverse gap-3 border-t {{ config('blind.ui.dark_divider_color') }} pt-5 sm:flex-row sm:justify-end">

        <a href="{{ route('admin.users.index') }}"
            class="inline-flex items-center justify-center rounded-lg border {{ config('blind.ui.dark_border_color') }} px-4 py-2.5 text-sm font-medium {{ config('blind.ui.dark_text_secondary_color') }} transition {{ config('blind.ui.dark_hover_color') }}">
            Cancelar
        </a>

        <button type="submit"
            class="inline-flex items-center justify-center rounded-lg {{ config('blind.ui.dark_button_color') }} px-4 py-2.5 text-sm font-semibold {{ config('blind.ui.dark_button_text_color') }} shadow-sm transition {{ config('blind.ui.dark_button_hover_color') }}">
            {{ $submitLabel }}
        </button>

    </div>
</form>
