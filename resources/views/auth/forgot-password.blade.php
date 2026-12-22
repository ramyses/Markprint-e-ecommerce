<x-guest-layout>
    <x-slot:title>Recuperar senha — MarkPrint Design</x-slot:title>

    <section class="flex flex-col gap-6 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-8">
        <div class="flex flex-col gap-1">
            <h2 class="font-display text-2xl font-bold">Esqueceu a senha?</h2>
            <p class="text-sm text-ink/60">
                Informe seu e-mail e enviaremos um link para criar uma nova senha.
            </p>
        </div>

        <x-auth-session-status class="rounded-md border border-mark-cyan/30 bg-mark-cyan/10 px-3 py-2 text-sm text-ink" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="flex flex-col gap-4">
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
                    class="mp-input min-h-11"
                    placeholder="voce@empresa.com.br"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <button type="submit" class="mp-btn-primary w-full">
                Enviar link de recuperação
            </button>

            <a href="{{ route('login') }}" class="text-center text-sm font-semibold text-ink/60 hover:text-ink">
                Voltar para entrar
            </a>
        </form>
    </section>
</x-guest-layout>
