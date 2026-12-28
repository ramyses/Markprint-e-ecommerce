<!DOCTYPE html>
<html lang="pt-BR" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'PDV — MarkPrint' }}</title>
    <link rel="icon" href="{{ asset('brand/LOGO REDONDA ICONE_Prancheta 1.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700|syne:700,800|jetbrains-mono:400,500" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="min-h-screen min-w-0 overflow-x-hidden bg-paper font-sans text-ink antialiased">
    <header class="no-print sticky top-0 z-50 border-b border-white/10 bg-ink text-paper">
        <div class="flex h-14 items-center justify-between gap-3 px-4 sm:h-16 sm:px-6">
            <div class="flex min-w-0 items-center gap-3">
                <a href="{{ route('pos.terminal') }}" class="shrink-0 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
                    <img
                        src="{{ asset('brand/LOGO COLORIDA fundo preto.png') }}"
                        alt="MarkPrint Design"
                        class="h-8 w-auto max-w-[132px] object-contain object-left sm:h-10 sm:max-w-[160px]"
                    >
                </a>
                <span class="rounded bg-mark-yellow px-2 py-1 font-mono text-xs font-semibold uppercase tracking-wide text-ink">PDV</span>
            </div>
            <nav class="flex items-center gap-2 text-sm font-semibold">
                <a href="{{ route('filament.admin.pages.dashboard') }}" class="hidden rounded px-3 py-2 text-paper hover:text-mark-yellow sm:inline">Admin</a>
                <a href="{{ route('home') }}" class="hidden rounded px-3 py-2 text-paper hover:text-mark-yellow sm:inline">Loja</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="inline-flex min-h-11 items-center rounded-md border border-white/20 px-3 py-2 text-paper hover:border-mark-yellow hover:text-mark-yellow">
                        Sair
                    </button>
                </form>
            </nav>
        </div>
    </header>

    <main class="min-w-0">
        {{ $slot }}
    </main>
    @livewireScripts
</body>
</html>
