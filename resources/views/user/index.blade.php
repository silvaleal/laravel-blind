<x-layouts.user>

    {{-- Cabeçalho --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8 gap-3">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight">
                Boas-vindas, {{ Auth::user()->name ?? 'Usuário' }}.
            </h1>
            <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                Acompanhe as informações e gerencie sua conta.
            </p>
        </div>

        <span class="text-xs px-3 py-2 rounded-lg bg-zinc-800 border border-white/5 text-zinc-300">
            Visão geral
        </span>
    </div>


    {{-- Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-4">

        <x-partials.card 
            title="Segurança" 
            text="Gerenciar conta" 
            href="{{ route('user.security') }}"
            description="Senha e configurações de acesso" 
            bottom="Acessar configurações">

            <x-ui.icon-shield/>
        </x-partials.card>

        <x-partials.card 
            title="Último acesso" 
            text="{{ Carbon\Carbon::parse(Auth::user()->last_access)->diffForHumans() }}"
            description="{{ Auth::user()->last_access }}">

            <x-ui.icon-clock/>
        </x-partials.card>

        <x-partials.card 
            title="Verificação de e-mail"
            description="{{ Auth::user()->email_verified_at ? 'Sua conta está confirmada' : 'Sua conta não está confirmada' }}."
            text="{{ Auth::user()->email_verified_at ? 'Verificado' : 'Não verificado' }}">

            <x-ui.icon-check/>
        </x-partials.card>
    </div>

</x-layouts.user>