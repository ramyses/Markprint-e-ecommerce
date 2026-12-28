<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Comprovante {{ $order->number }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=manrope:400,600,700|syne:700|jetbrains-mono:400" rel="stylesheet" />
    @vite(['resources/css/app.css'])
    <style>
        @media print { .no-print { display: none !important; } }
    </style>
</head>
<body class="bg-paper font-sans text-ink">
    <div class="mx-auto max-w-xl px-4 py-8">
        <div class="no-print mb-4 flex gap-2">
            <button type="button" onclick="window.print()" class="mp-btn-primary">Imprimir</button>
            <a href="{{ route('pos.terminal') }}" class="mp-btn-ghost">Voltar ao PDV</a>
        </div>

        <article class="mp-panel space-y-4 p-6">
            <header class="border-b border-ink/10 pb-4">
                <p class="font-mono text-xs uppercase tracking-widest text-ink/50">MarkPrint Design · PDV</p>
                <h1 class="font-display text-3xl font-bold">Comprovante de venda</h1>
                <p class="mt-1 font-mono">{{ $order->number }}</p>
                <p class="text-sm text-ink/60">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </header>

            <section class="space-y-1 text-sm">
                <p><strong>Cliente:</strong> {{ $order->displayCustomer() }}</p>
                @if ($order->customer_type?->value === 'company')
                    <p><strong>Razão social:</strong> {{ $order->company_name }}</p>
                @endif
                <p><strong>Contato:</strong> {{ $order->customer_name }} @if($order->customer_phone) · {{ $order->customer_phone }} @endif</p>
                @if ($order->formattedDocument())
                    <p><strong>Documento:</strong> {{ $order->formattedDocument() }}</p>
                @endif
                <p><strong>Entrega:</strong> {{ $order->fulfillment?->label() ?? 'Retirada na loja' }}</p>
                <p><strong>Pagamento:</strong> {{ $order->payment_method?->label() ?? '—' }} @if($order->paid_at) · pago em {{ $order->paid_at->format('d/m/Y H:i') }} @endif</p>
            </section>

            <section>
                <h2 class="mb-2 font-display text-lg font-bold">Itens</h2>
                @foreach ($order->items as $item)
                    <div class="border-b border-ink/10 py-2 text-sm">
                        <div class="flex justify-between gap-3">
                            <p>{{ $item->quantity }}x {{ $item->product_name }}</p>
                            <p>R$ {{ number_format($item->total_cents / 100, 2, ',', '.') }}</p>
                        </div>
                        @if ($item->custom_text)
                            <p class="text-ink/60">Texto: {{ $item->custom_text }}</p>
                        @endif
                        @if ($item->personalization)
                            @foreach ($item->personalization as $option)
                                @if (is_array($option) && isset($option['option'], $option['label']))
                                    <p class="text-ink/60">{{ $option['option'] }}: {{ $option['label'] }}</p>
                                @endif
                            @endforeach
                        @endif
                    </div>
                @endforeach
            </section>

            <p class="text-right font-display text-2xl font-bold">{{ $order->formattedTotal() }}</p>
            @if ($order->customer_notes)
                <p class="text-sm text-ink/70">Obs.: {{ $order->customer_notes }}</p>
            @endif
            <p class="text-xs text-ink/50">Pedido em produção. Apresente este comprovante na retirada.</p>
        </article>
    </div>
</body>
</html>
