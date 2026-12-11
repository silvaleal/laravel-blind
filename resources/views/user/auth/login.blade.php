<x-layouts.center>
    <div>
        <div class="mb-6 text-center">
            <h2 class="text-xl font-light tracking-tight text-white">Acesse sua conta</h2>
            <p class="mt-1 text-sm text-white/40">Entre com suas credenciais para continuar.</p>
        </div>

        @if (session('success'))
            <div class="mb-4 rounded-lg border border-emerald-400/20 bg-emerald-400/10 p-3 text-sm text-emerald-100/90">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg border border-red-400/20 bg-red-400/10 p-3 text-sm text-red-100/90">
                {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('user.login.store') }}" method="post" class="flex flex-col gap-4">
            @csrf

            <x-partials.input type="email" name="email" title="Email" placeholder="voce@exemplo.com" required />

            <x-partials.input type="password" name="password" title="Senha" placeholder="••••••••" required />

            <x-partials.button class="mt-2">
                Entrar
            </x-partials.button>
        </form>

        <div class="flex gap-2">
            <p class="mt-6 text-center text-sm text-white/40">
                Ainda não tem conta?
                <a class="font-medium text-white underline decoration-white/30 underline-offset-4 hover:text-white/80"
                    href="{{ route('user.register') }}">
                    Criar conta
                </a>
            </p>
            <p class="mt-6 text-center text-sm text-white/40">
                Esqueceu sua senha?
                <a class="font-medium text-white underline decoration-white/30 underline-offset-4 hover:text-white/80"
                    href="{{ route('user.auth.recover-password') }}">
                    Recuperar senha
                </a>
            </p>
        </div>
    </div>
</x-layouts.center>
