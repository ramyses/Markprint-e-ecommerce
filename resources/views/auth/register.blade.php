<x-guest-layout>
    <x-slot:title>Criar conta — MarkPrint Design</x-slot:title>

    <section class="flex flex-col gap-6 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-8">
        <div class="flex flex-col gap-1 lg:hidden">
            <h2 class="font-display text-2xl font-bold">Sua conta MarkPrint</h2>
            <p class="text-sm text-ink/60">Entre para personalizar produtos, enviar artes e acompanhar pedidos.</p>
        </div>
        <div class="hidden flex-col gap-1 lg:flex">
            <h2 class="font-display text-2xl font-bold">Crie sua conta</h2>
            <p class="text-sm text-ink/60">Cadastro rápido para personalizar e acompanhar pedidos.</p>
        </div>

        @include('auth.partials.mode-tabs', ['active' => 'register'])

        <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
                <label for="name" class="mp-label mb-0">Nome completo</label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Mariana Almeida"
                    class="mp-input min-h-11"
                >
                <x-input-error :messages="$errors->get('name')" class="mt-1" />
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="email" class="mp-label mb-0">E-mail</label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="mariana@empresa.com.br"
                    class="mp-input min-h-11"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1" />
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="phone" class="mp-label mb-0">WhatsApp / Telefone</label>
                <input
                    id="phone"
                    type="tel"
                    name="phone"
                    value="{{ old('phone') }}"
                    required
                    autocomplete="tel"
                    placeholder="(11) 98765-4321"
                    class="mp-input min-h-11"
                >
                <x-input-error :messages="$errors->get('phone')" class="mt-1" />
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password" class="mp-label mb-0">Criar senha</label>
                <x-password-input
                    id="password"
                    name="password"
                    autocomplete="new-password"
                    placeholder="Mínimo 8 caracteres"
                />
                <x-input-error :messages="$errors->get('password')" class="mt-1" />
            </div>

            <div class="flex flex-col gap-1.5">
                <label for="password_confirmation" class="mp-label mb-0">Confirmar senha</label>
                <x-password-input
                    id="password_confirmation"
                    name="password_confirmation"
                    autocomplete="new-password"
                    placeholder="Repita a senha"
                />
            </div>

            <button type="submit" class="mp-btn-primary w-full">
                Criar conta
            </button>
        </form>
    </section>
</x-guest-layout>
