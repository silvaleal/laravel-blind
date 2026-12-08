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

        {{-- Segurança --}}
        <a href="{{ route('user.security') }}" class="{{ config('blind.ui.card') }} hover:-translate-y-0.5 hover:shadow-lg">

            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }}">Segurança</p>
                    <h2 class="text-lg font-medium mt-2">Gerenciar conta</h2>
                    <p class="text-xs {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                        Senha e configurações de acesso.
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-zinc-700/40 text-zinc-300 group-hover:bg-zinc-700 transition">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11z"/>
                        <path d="m9 12 2 2 4-4"/>
                    </svg>
                </div>
            </div>

            <div class="flex items-center gap-2 mt-5 text-sm text-zinc-400 group-hover:text-white transition">
                <span>Acessar configurações</span>
                <span>→</span>
            </div>
        </a>


        {{-- Último acesso --}}
        <div class="{{ config('blind.ui.card') }}">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }}">Último acesso</p>
                    <h2 class="text-2xl font-semibold mt-2">{{ Carbon\Carbon::parse(Auth::user()->last_access)->diffForHumans()}}</h2>
                    <p class="text-xs {{ config('blind.ui.dark_text_secondary_color') }} mt-1">
                        {{ Auth::user()->last_access}}
                    </p>
                </div>

                <div class="p-3 rounded-xl bg-zinc-700/40 text-zinc-300">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <circle cx="12" cy="12" r="10"/>
                        <path d="M12 6v6l4 2"/>
                    </svg>
                </div>
            </div>
        </div>


        {{-- E-mail --}}
        <div class="{{ config('blind.ui.card') }}">
            <div class="flex justify-between items-start">
                <div>
                    <p class="text-sm {{ config('blind.ui.dark_text_secondary_color') }}">Verificação de e-mail</p>
                    <h2 class="text-2xl font-semibold mt-2">{{ Auth::user()->email_verified_at ? 'Verificado' : 'Não verificado' }}</h2>
                    <p class="text-xs {{ Auth::user()->email_verified_at ? 'text-emerald-400' : 'text-red-400' }} mt-1">
                        {{ Auth::user()->email_verified_at ? 'Sua conta está confirmada' : 'Sua conta não está confirmada' }}.
                    </p>
                </div>

                <div class="p-3 rounded-xl {{ Auth::user()->email_verified_at ? 'bg-emerald-500/10 text-emerald-400' : 'bg-red-500/10 text-red-400' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" width="22" height="22"
                        viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/>
                        <path d="m9 11 3 3L22 4"/>
                    </svg>
                </div>
            </div>
        </div>
    </div>

</x-layouts.user>