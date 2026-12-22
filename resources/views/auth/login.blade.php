<x-guest-layout>
    <x-slot:title>Entrar — MarkPrint Design</x-slot:title>

    <section class="flex flex-col gap-6 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-8">
        <div class="flex flex-col gap-1">
            <h2 class="font-display text-2xl font-bold">Acesse sua conta</h2>
            <p class="text-sm text-ink/60">Entre ou crie um cadastro rápido para continuar.</p>
        </div>

        @include('auth.partials.mode-tabs', ['active' => 'login'])

        <x-auth-session-status class="rounded-md border border-mark-cyan/30 bg-mark-cyan/10 px-3 py-2 text-sm text-ink" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="email" class="mp-label mb-0">E-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="voce@empresa.com.br"
                    class="mp-input min-h-11"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="flex flex-col gap-1.5">
                <div class="flex items-center justify-between gap-2">
                    <label for="password" class="mp-label mb-0">Senha</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="text-xs text-ink/55 underline hover:text-ink">
                            Esqueci minha senha
                        </a>
                    @endif
                </div>
                <x-password-input
                    id="password"
                    name="password"
                    autocomplete="current-password"
                    placeholder="••••••••"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-ink/70">
                <input id="remember_me" type="checkbox" name="remember" class="rounded border-ink/20 text-ink focus:ring-mark-yellow">
                <span>Lembrar de mim</span>
            </label>

            <button type="submit" class="mp-btn-primary w-full">
                Entrar
            </button>
        </form>
    </section>
</x-guest-layout>
