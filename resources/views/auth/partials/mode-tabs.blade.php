@props(['active' => 'login'])

<div role="tablist" aria-label="Modo de acesso" class="grid grid-cols-2 gap-1 rounded-md bg-paper-muted p-1">
    <a
        href="{{ route('login') }}"
        role="tab"
        aria-selected="{{ $active === 'login' ? 'true' : 'false' }}"
        @class([
            'inline-flex min-h-10 items-center justify-center rounded-sm text-sm font-semibold transition-colors',
            'bg-ink text-mark-yellow' => $active === 'login',
            'bg-transparent text-ink hover:bg-white/70' => $active !== 'login',
        ])
    >
        Entrar
    </a>
    <a
        href="{{ route('register') }}"
        role="tab"
        aria-selected="{{ $active === 'register' ? 'true' : 'false' }}"
        @class([
            'inline-flex min-h-10 items-center justify-center rounded-sm text-sm font-semibold transition-colors',
            'bg-ink text-mark-yellow' => $active === 'register',
            'bg-transparent text-ink hover:bg-white/70' => $active !== 'register',
        ])
    >
        Criar conta
    </a>
</div>
