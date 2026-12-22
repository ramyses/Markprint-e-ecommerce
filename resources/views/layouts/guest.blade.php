<!DOCTYPE html>
<html lang="pt-BR" class="overflow-x-hidden">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? 'Acesse sua conta — MarkPrint Design' }}</title>
    <link rel="icon" href="{{ asset('brand/LOGO REDONDA ICONE_Prancheta 1.png') }}">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,500,600,700|syne:700,800|jetbrains-mono:400,500" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen overflow-x-hidden bg-paper font-sans text-ink antialiased lg:grid lg:grid-cols-12">
    {{-- Desktop: coluna de marca --}}
    <aside
        class="relative hidden flex-col justify-between border-r border-white/10 bg-ink p-8 text-paper lg:col-span-5 lg:flex lg:min-h-screen lg:p-12"
        style="background-image: radial-gradient(circle at 15% 20%, rgba(42, 212, 255, 0.14), transparent 45%), radial-gradient(circle at 85% 85%, rgba(255, 45, 155, 0.14), transparent 45%);"
    >
        <a href="{{ route('home') }}" class="inline-flex self-start rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
            <img
                src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}"
                alt="MarkPrint Design"
                class="h-10 w-auto max-w-[200px] object-contain object-left"
            >
        </a>

        <div class="flex max-w-md flex-col gap-4">
            <span class="text-xs font-semibold uppercase tracking-widest text-mark-yellow">MarkPrint Design</span>
            <h1 class="font-display text-3xl font-bold text-balance sm:text-4xl">
                Personalize seus produtos e envie suas artes.
            </h1>
            <p class="text-base text-paper/70">
                Com sua conta, você envia arquivos de arte, acompanha prévias antes da produção e solicita projetos sob encomenda.
            </p>
        </div>

        <a href="{{ route('home') }}" class="inline-flex items-center gap-1 self-start text-sm font-semibold text-paper transition-colors hover:text-mark-yellow">
            <span class="material-symbols-outlined text-[20px]" aria-hidden="true">arrow_back</span>
            <span>Voltar para a loja</span>
        </a>
    </aside>

    {{-- Mobile: header compacto --}}
    <header class="border-b border-white/10 bg-ink text-paper lg:hidden">
        <div class="flex items-center justify-between gap-4 px-4 py-3">
            <a href="{{ route('home') }}" class="rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
                <img
                    src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}"
                    alt="MarkPrint Design"
                    class="h-8 w-auto max-w-[140px] object-contain object-left"
                >
            </a>
            <a href="{{ route('home') }}" class="inline-flex items-center gap-1 text-xs font-semibold transition-colors hover:text-mark-yellow">
                <span class="material-symbols-outlined text-[18px]" aria-hidden="true">arrow_back</span>
                <span>Voltar</span>
            </a>
        </div>
    </header>

    <main class="flex flex-1 items-center justify-center px-4 py-8 sm:px-6 lg:col-span-7 lg:min-h-screen lg:p-12">
        <div class="w-full max-w-md">
            {{ $slot }}
        </div>
    </main>
</body>
</html>
