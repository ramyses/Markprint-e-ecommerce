@extends('layouts.store')

@section('title', 'Pedido '.$order->number.' — MarkPrint')

@section('content')
<div class="mp-container py-10">
    <p class="text-sm uppercase tracking-widest text-ink/50">Pedido</p>
    <h1 class="font-display text-4xl font-bold">{{ $order->number }}</h1>
    <p class="mt-2 text-lg">Status: <strong>{{ $order->status->label() }}</strong></p>
    <p class="text-ink/60">Total: {{ $order->formattedTotal() }}</p>

    <div class="mt-8 grid gap-6 lg:grid-cols-2">
        <div class="mp-panel space-y-3 p-5">
            <h2 class="font-display text-xl font-bold">Itens</h2>
            @foreach ($order->items as $item)
                <div class="border-b border-ink/10 pb-3">
                    <p class="font-semibold">{{ $item->quantity }}x {{ $item->product_name }}</p>
                    <p class="text-sm text-ink/60">R$ {{ number_format($item->total_cents / 100, 2, ',', '.') }}</p>
                    @if ($item->custom_text)
                        <p class="text-sm"><strong>Texto:</strong> {{ $item->custom_text }}</p>
                    @endif
                    @if ($item->personalization)
                        <ul class="text-sm text-ink/70">
                            @foreach ($item->personalization as $option)
                                <li>{{ $option['option'] }}: {{ $option['label'] }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($item->artwork_path && auth()->check())
                        <a href="{{ route('orders.artwork', [$order, $item->id]) }}" class="text-sm text-mark-magenta underline">Baixar arte</a>
                    @endif
                </div>
            @endforeach
        </div>

        <div class="space-y-6">
            <div class="mp-panel space-y-2 p-5">
                <h2 class="font-display text-xl font-bold">{{ $order->isPickup() ? 'Retirada' : 'Entrega' }}</h2>
                <p>{{ $order->displayCustomer() }}@if($order->customer_email) · {{ $order->customer_email }}@endif</p>
                @if ($order->company_name)
                    <p class="text-sm text-ink/70">{{ $order->company_name }}@if($order->formattedDocument()) · {{ $order->formattedDocument() }}@endif</p>
                @endif
                @if ($order->isPickup())
                    <p>Retirada na loja MarkPrint.</p>
                @else
                    <p>
                        {{ $order->shipping_street }}
                        @if ($order->shipping_number), {{ $order->shipping_number }} @endif
                        <br>
                        {{ $order->shipping_district }} — {{ $order->shipping_city }}/{{ $order->shipping_state }}
                        <br>
                        CEP {{ $order->shipping_postal_code }}
                    </p>
                @endif
            </div>

            <div class="mp-panel space-y-2 p-5">
                <h2 class="font-display text-xl font-bold">Histórico</h2>
                @forelse ($order->statusHistories as $history)
                    <div class="text-sm">
                        <strong>{{ $history->to_status?->label() ?? $history->to_status }}</strong>
                        <span class="text-ink/50">· {{ $history->created_at->format('d/m/Y H:i') }}</span>
                        @if ($history->note)
                            <p class="text-ink/70">{{ $history->note }}</p>
                        @endif
                    </div>
                @empty
                    <p class="text-sm text-ink/60">Sem histórico ainda.</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
