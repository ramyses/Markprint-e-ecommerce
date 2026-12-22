<div class="mp-container flex flex-col gap-8 py-10 sm:gap-10 sm:py-12">
    <div class="flex flex-col gap-1">
        <h1 class="font-display text-3xl font-bold sm:text-4xl">Carrinho</h1>
        <p class="text-sm text-ink/60 sm:text-base">Confira os itens e as artes anexadas antes de ir para o checkout.</p>
    </div>

    @if ($cart->items->isEmpty())
        <div class="rounded-lg border border-ink/10 bg-white/90 p-8">
            <p class="text-ink/70">Seu carrinho está vazio.</p>
            <a href="{{ route('catalog') }}" class="mp-btn-primary mt-4 inline-flex">Ir ao catálogo</a>
        </div>
    @else
        <div class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <section aria-label="Itens do carrinho" class="flex flex-col gap-4 lg:col-span-8">
                @foreach ($cart->items as $item)
                    @php
                        $image = \App\Support\ProductVisual::urlForProduct($item->product);
                        $lineTotal = $item->lineTotalCents();
                    @endphp
                    <article
                        class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-4 sm:flex-row sm:items-start sm:gap-6 sm:p-5"
                        wire:key="cart-item-{{ $item->id }}"
                    >
                        <div class="h-28 w-28 shrink-0 overflow-hidden rounded-md bg-ink">
                            @if ($image)
                                <img src="{{ $image }}" alt="{{ $item->product->name }}" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full items-center justify-center p-3">
                                    <img src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}" alt="" class="max-h-12 object-contain">
                                </div>
                            @endif
                        </div>

                        <div class="flex min-w-0 flex-1 flex-col gap-3">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex min-w-0 flex-col gap-1">
                                    <h2 class="text-lg font-bold leading-snug">{{ $item->product->name }}</h2>
                                    @if ($item->product->sku)
                                        <span class="font-mono text-xs text-ink/45">SKU: {{ $item->product->sku }}</span>
                                    @endif
                                </div>
                                <button
                                    type="button"
                                    wire:click="removeItem({{ $item->id }})"
                                    class="inline-flex shrink-0 items-center gap-1 rounded-sm px-2 py-1 text-sm text-ink/50 transition-colors hover:text-red-600"
                                    aria-label="Remover {{ $item->product->name }}"
                                >
                                    <span class="material-symbols-outlined text-[18px]" aria-hidden="true">delete</span>
                                    <span>Remover</span>
                                </button>
                            </div>

                            <div class="flex flex-col gap-1 rounded-md bg-paper-muted p-3">
                                @if ($item->personalization)
                                    @foreach ($item->personalization as $option)
                                        <span class="text-sm text-ink">{{ $option['option'] }}: {{ $option['label'] }}</span>
                                    @endforeach
                                @endif
                                @if ($item->custom_text)
                                    <span class="text-sm text-ink/60">Texto: “{{ $item->custom_text }}”</span>
                                @endif
                                @if ($item->artwork_path)
                                    <div class="flex flex-wrap items-center gap-2 pt-1">
                                        <span class="inline-flex items-center gap-1 rounded-sm bg-success px-2 py-1 text-success-on">
                                            <span class="material-symbols-outlined text-[14px]" aria-hidden="true">attach_file</span>
                                            <span class="text-xs font-semibold">Arte anexada</span>
                                        </span>
                                        <span class="font-mono text-xs text-ink/45">{{ basename($item->artwork_path) }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="flex items-center justify-between gap-4 border-t border-ink/10 pt-3">
                                <div class="flex items-center gap-1">
                                    <button
                                        type="button"
                                        wire:click="updateQuantity({{ $item->id }}, {{ max(1, $item->quantity - 1) }})"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-ink/15 bg-white hover:bg-paper-muted"
                                        aria-label="Diminuir quantidade"
                                    >
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">remove</span>
                                    </button>
                                    <input
                                        type="number"
                                        min="1"
                                        value="{{ $item->quantity }}"
                                        wire:change="updateQuantity({{ $item->id }}, $event.target.value)"
                                        aria-label="Quantidade"
                                        class="mp-input h-9 w-14 px-1 text-center tabular-nums"
                                    >
                                    <button
                                        type="button"
                                        wire:click="updateQuantity({{ $item->id }}, {{ $item->quantity + 1 }})"
                                        class="inline-flex h-9 w-9 items-center justify-center rounded-md border border-ink/15 bg-white hover:bg-paper-muted"
                                        aria-label="Aumentar quantidade"
                                    >
                                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">add</span>
                                    </button>
                                </div>
                                <span class="text-lg font-bold tabular-nums">
                                    R$ {{ number_format($lineTotal / 100, 2, ',', '.') }}
                                </span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </section>

            <aside aria-label="Resumo do carrinho" class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 lg:col-span-4">
                <h2 class="font-display text-xl font-bold">Resumo</h2>
                <div class="flex items-center justify-between gap-4 border-y border-ink/10 py-4">
                    <span class="font-semibold">Subtotal</span>
                    <span class="font-display text-2xl font-bold tabular-nums">
                        R$ {{ number_format($subtotal / 100, 2, ',', '.') }}
                    </span>
                </div>
                <p class="text-xs text-ink/55 sm:text-sm">
                    Sem cobrança ou frete calculado nesta fase. A confirmação gera um pedido para revisão da equipe.
                </p>
                <a href="{{ route('checkout') }}" class="mp-btn-primary w-full justify-center">Ir para checkout</a>
            </aside>
        </div>
    @endif
</div>
