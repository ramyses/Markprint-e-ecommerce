<!DOCTYPE html>
<html lang="pt-BR" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @if (! empty($title))
            {{ $title }}
        @else
            @yield('title', 'MarkPrint Design')
        @endif
    </title>
    <link rel="icon" href="{{ asset('brand/LOGO REDONDA ICONE_Prancheta 1.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700|syne:700,800|jetbrains-mono:400,500" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="min-w-0 overflow-x-hidden font-sans antialiased">
    <header class="sticky top-0 z-50 border-b border-white/10 bg-ink text-paper">
        <div class="mp-container flex h-14 min-w-0 items-center justify-between gap-3 sm:h-16 sm:gap-6">
            <a href="{{ route('home') }}" class="min-w-0 shrink rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
                <img
                    src="{{ asset('brand/LOGO COLORIDA fundo preto.png') }}"
                    alt="MarkPrint Design"
                    class="h-8 w-auto max-w-[132px] object-contain object-left sm:h-10 sm:max-w-[180px]"
                >
            </a>
            <nav class="hidden items-center gap-6 text-sm font-semibold text-paper md:flex" aria-label="Navegação principal">
                <a href="{{ route('catalog') }}" @class(['transition-colors hover:text-mark-yellow', 'text-mark-yellow' => request()->routeIs('catalog', 'products.show')])>Catálogo</a>
                <a href="{{ route('art-requests.create') }}" @class(['transition-colors hover:text-mark-yellow', 'text-mark-yellow' => request()->routeIs('art-requests.*')])>Arte sob encomenda</a>
                <a href="{{ route('cart') }}" @class(['transition-colors hover:text-mark-yellow', 'text-mark-yellow' => request()->routeIs('cart', 'checkout')])>Carrinho</a>
                @auth
                    <a href="{{ route('account') }}" @class(['transition-colors hover:text-mark-yellow', 'text-mark-yellow' => request()->routeIs('account', 'orders.*')])>Minha conta</a>
                    @if (auth()->user()->is_admin)
                        <a href="{{ route('pos.terminal') }}" class="transition-colors hover:text-mark-yellow">PDV</a>
                    @endif
                @endauth
            </nav>

            {{-- Mobile: ícones WhatsApp / Carrinho / Conta --}}
            <div class="flex shrink-0 items-center gap-0.5 md:hidden" aria-label="Ações rápidas">
                <a
                    href="https://wa.me/{{ preg_replace('/\D+/', '', (string) config('services.whatsapp.number')) }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex size-10 items-center justify-center rounded-md text-paper transition-colors hover:bg-white/10 hover:text-mark-yellow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow"
                    aria-label="WhatsApp"
                >
                    <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                    </svg>
                </a>
                <a
                    href="{{ route('cart') }}"
                    @class([
                        'inline-flex size-10 items-center justify-center rounded-md transition-colors hover:bg-white/10 hover:text-mark-yellow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow',
                        'text-mark-yellow' => request()->routeIs('cart', 'checkout'),
                        'text-paper' => ! request()->routeIs('cart', 'checkout'),
                    ])
                    aria-label="Carrinho"
                >
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">shopping_cart</span>
                </a>
                <a
                    href="{{ auth()->check() ? route('account') : route('login') }}"
                    @class([
                        'inline-flex size-10 items-center justify-center rounded-md transition-colors hover:bg-white/10 hover:text-mark-yellow focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow',
                        'text-mark-yellow' => request()->routeIs('account', 'orders.*', 'login', 'register'),
                        'text-paper' => ! request()->routeIs('account', 'orders.*', 'login', 'register'),
                    ])
                    aria-label="{{ auth()->check() ? 'Minha conta' : 'Entrar' }}"
                >
                    <span class="material-symbols-outlined text-[22px]" aria-hidden="true">person</span>
                </a>
            </div>

            @auth
                <div class="hidden shrink-0 items-center gap-2 md:flex">
                    <span class="max-w-[140px] truncate text-sm font-semibold text-mark-yellow">
                        {{ auth()->user()->name }}
                    </span>
                    <a href="{{ route('account') }}" class="mp-btn-primary min-h-11 px-5 py-3 text-sm">
                        Minha conta
                    </a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="inline-flex min-h-11 items-center gap-1 rounded-md border border-white/20 px-4 py-2 text-sm font-semibold text-paper transition-colors hover:border-mark-yellow hover:text-mark-yellow">
                            <span class="material-symbols-outlined text-[18px] text-mark-yellow" aria-hidden="true">logout</span>
                            Sair
                        </button>
                    </form>
                </div>
            @else
                <div class="hidden shrink-0 items-center gap-2 md:flex">
                    <a href="{{ route('login') }}" class="mp-btn-ghost min-h-11 border-white/20 px-5 py-3 text-sm text-paper hover:border-mark-yellow hover:text-mark-yellow">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="mp-btn-primary min-h-11 px-5 py-3 text-sm">
                        Criar conta
                    </a>
                </div>
            @endauth
        </div>
    </header>

    @if (session('status'))
        <div class="mp-container pt-4">
            <div class="rounded-md border border-mark-cyan/30 bg-mark-cyan/10 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        </div>
    @endif

    <main class="min-w-0">
        {{ $slot ?? '' }}
        @yield('content')
    </main>

    @php
        $whatsappNumber = preg_replace('/\D+/', '', (string) config('services.whatsapp.number'));
        $whatsappDisplay = $whatsappNumber
            ? preg_replace('/^(\d{2})(\d{2})(\d{4,5})(\d{4})$/', '+$1 ($2) $3-$4', $whatsappNumber)
            : null;
        $contactEmail = config('services.markprint.email');
        $instagramUrl = config('services.markprint.instagram');
        $facebookUrl = config('services.markprint.facebook');
        $attendanceHours = config('services.markprint.hours');
    @endphp

    <footer class="border-t border-white/10 bg-ink text-paper">
        <div class="mp-brand-gradient h-1 w-full" aria-hidden="true"></div>
        <div class="mp-container grid grid-cols-1 gap-10 py-12 sm:grid-cols-2 sm:py-14 md:grid-cols-4 md:gap-8">
            {{-- Marca --}}
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="w-fit rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
                    <img
                        src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}"
                        alt="MarkPrint Design"
                        class="h-20 w-auto max-w-[260px] object-contain object-left sm:h-24 sm:max-w-[300px]"
                    >
                </a>
                <div class="flex items-center gap-2">
                    @if ($whatsappNumber)
                        <a
                            href="https://wa.me/{{ $whatsappNumber }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex size-10 items-center justify-center rounded-full border border-white/20 text-paper transition hover:border-mark-yellow hover:bg-mark-yellow/20 hover:text-mark-yellow"
                            aria-label="WhatsApp"
                        >
                            <svg class="size-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 0 1-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 0 1-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 0 1 2.893 6.994c-.003 5.45-4.435 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0 0 12.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 0 0 5.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 0 0-3.48-8.413z"/>
                            </svg>
                        </a>
                    @endif
                    @if ($instagramUrl)
                        <a
                            href="{{ $instagramUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex size-10 items-center justify-center rounded-full border border-white/20 text-paper transition hover:border-mark-yellow hover:bg-mark-yellow/20 hover:text-mark-yellow"
                            aria-label="Instagram"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">photo_camera</span>
                        </a>
                    @endif
                    @if ($facebookUrl)
                        <a
                            href="{{ $facebookUrl }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="inline-flex size-10 items-center justify-center rounded-full border border-white/20 text-paper transition hover:border-mark-yellow hover:bg-mark-yellow/20 hover:text-mark-yellow"
                            aria-label="Facebook"
                        >
                            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">public</span>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Institucional / Loja --}}
            <div class="flex flex-col gap-4">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-paper">Institucional</h2>
                <nav class="flex flex-col gap-2 text-sm text-paper/65" aria-label="Institucional">
                    <a href="{{ route('catalog') }}" class="transition-colors hover:text-mark-yellow">Catálogo</a>
                    <a href="{{ route('art-requests.create') }}" class="transition-colors hover:text-mark-yellow">Arte sob encomenda</a>
                    <a href="{{ route('home') }}#pedir-arte" class="transition-colors hover:text-mark-yellow">Como personalizar</a>
                    <a href="{{ route('cart') }}" class="transition-colors hover:text-mark-yellow">Carrinho</a>
                    @auth
                        <a href="{{ route('account') }}" class="transition-colors hover:text-mark-yellow">Minha conta</a>
                        <a href="{{ route('account', ['secao' => 'pedidos']) }}" class="transition-colors hover:text-mark-yellow">Meus pedidos</a>
                    @else
                        <a href="{{ route('login') }}" class="transition-colors hover:text-mark-yellow">Entrar</a>
                        <a href="{{ route('register') }}" class="transition-colors hover:text-mark-yellow">Criar conta</a>
                    @endauth
                </nav>
            </div>

            {{-- Atendimento --}}
            <div class="flex flex-col gap-4">
                <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-paper">Atendimento</h2>
                <div class="flex flex-col gap-4 text-sm">
                    @if ($whatsappNumber)
                        <a
                            href="https://wa.me/{{ $whatsappNumber }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="flex flex-col gap-0.5 transition-colors hover:text-mark-yellow"
                        >
                            <span class="inline-flex items-center gap-2 font-semibold text-paper">
                                <span class="material-symbols-outlined text-[18px] text-mark-magenta" aria-hidden="true">chat</span>
                                Fale no WhatsApp
                            </span>
                            @if ($whatsappDisplay)
                                <span class="pl-7 text-paper/65">{{ $whatsappDisplay }}</span>
                            @endif
                        </a>
                    @endif
                    @if ($contactEmail)
                        <a href="mailto:{{ $contactEmail }}" class="flex flex-col gap-0.5 transition-colors hover:text-mark-yellow">
                            <span class="inline-flex items-center gap-2 font-semibold text-paper">
                                <span class="material-symbols-outlined text-[18px] text-mark-cyan" aria-hidden="true">mail</span>
                                Envie um e-mail
                            </span>
                            <span class="break-all pl-7 text-paper/65">{{ $contactEmail }}</span>
                        </a>
                    @endif
                    @if ($attendanceHours)
                        <div class="border-t border-white/10 pt-4">
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-paper">Horário de atendimento</p>
                            <p class="pt-1 text-paper/65">{{ $attendanceHours }}</p>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Pagamento --}}
            <div class="flex flex-col gap-6">
                <div class="flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-paper">Formas de pagamento</h2>
                    <ul class="flex flex-wrap gap-2 text-xs font-semibold text-paper/85">
                        <li class="rounded border border-white/20 bg-white/5 px-2.5 py-1.5">Pix</li>
                        <li class="rounded border border-white/20 bg-white/5 px-2.5 py-1.5">Cartão</li>
                        <li class="rounded border border-white/20 bg-white/5 px-2.5 py-1.5">Boleto</li>
                    </ul>
                    <p class="text-xs text-paper/50">Checkout simulado na fase atual do site.</p>
                </div>
                <div class="flex flex-col gap-3">
                    <h2 class="text-xs font-bold uppercase tracking-[0.18em] text-paper">Compra segura</h2>
                    <p class="text-sm leading-relaxed text-paper/65">
                        Prévia da arte antes da produção. Seus dados e pedidos ficam na sua conta MarkPrint.
                    </p>
                </div>
            </div>
        </div>

        <div class="border-t border-white/10">
            <div class="mp-container py-5 text-xs text-paper/50 sm:text-sm">
                <p>© {{ date('Y') }} MarkPrint Design. Papelaria personalizável e comunicação visual.</p>
            </div>
        </div>
    </footer>

    @livewireScripts
</body>
</html>
