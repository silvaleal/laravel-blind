<x-layouts.app>
    <div class="min-h-screen bg-zinc-950 flex items-center justify-center px-4">

        <div class="w-full max-w-md rounded-2xl border border-zinc-800 bg-zinc-900 p-8 shadow-2xl text-center">

            <div class="mx-auto mb-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-500/10">
                <svg class="h-8 w-8 text-blue-500" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                        d="M3 8l9 6 9-6M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                </svg>
            </div>

            <h2 class="text-2xl font-semibold text-white">
                Verifique seu email
            </h2>

            <p class="mt-3 text-sm leading-relaxed text-zinc-400">
                Enviamos um link de verificação para seu endereço de email.
                Acesse sua caixa de entrada e confirme seu cadastro para continuar.
            </p>

            <div class="mt-6 rounded-xl border border-zinc-800 bg-zinc-950/50 p-4">
                <p class="text-xs text-zinc-500">
                    Não encontrou o email?
                </p>
                <p class="mt-1 text-sm text-zinc-300">
                    Verifique também sua caixa de spam ou lixo eletrônico.
                </p>
            </div>

            <button type="button"
                class="mt-6 w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-medium text-white transition hover:bg-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:ring-offset-zinc-900">
                Reenviar email de verificação
            </button>

            <p class="mt-6 text-xs text-zinc-600">
                © {{ date('Y') }} {{ config('app.name') }}. Todos os direitos reservados.
            </p>

        </div>

    </div>
</x-layouts.app>