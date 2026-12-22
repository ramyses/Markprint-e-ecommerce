@extends('layouts.store')

@section('title', 'Meus pedidos — MarkPrint')

@section('content')
<div class="mp-container py-10">
    <h1 class="font-display text-4xl font-bold">Meus pedidos</h1>
    <div class="mt-8 space-y-3">
        @forelse ($orders as $order)
            <a href="{{ route('orders.show', $order) }}" class="mp-panel flex flex-wrap items-center justify-between gap-3 p-4 hover:-translate-y-0.5">
                <div>
                    <p class="font-semibold">{{ $order->number }}</p>
                    <p class="text-sm text-ink/60">{{ $order->created_at->format('d/m/Y H:i') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-sm font-medium">{{ $order->status->label() }}</p>
                    <p class="font-display font-bold">{{ $order->formattedTotal() }}</p>
                </div>
            </a>
        @empty
            <p class="text-ink/60">Você ainda não tem pedidos.</p>
        @endforelse
    </div>
    <div class="mt-6">{{ $orders->links() }}</div>
</div>
@endsection
