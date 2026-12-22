<div class="mp-container flex flex-col gap-8 py-10 sm:gap-10 sm:py-12">
    <div class="flex flex-col gap-1">
        <h1 class="font-display text-3xl font-bold sm:text-4xl">Checkout simulado</h1>
        <p class="text-sm text-ink/60 sm:text-base">Preencha seus dados e endereço para registrar o pedido para revisão.</p>
    </div>

    <div class="flex items-center gap-3 rounded-lg border border-ink/10 bg-[#fff2a8] p-4 text-[#201c00]">
        <span class="material-symbols-outlined shrink-0 text-[20px]" aria-hidden="true">info</span>
        <p class="text-sm">
            Sem pagamento ou frete real nesta fase. Após confirmar, o pedido vai para <strong>aguardando revisão</strong> pela nossa equipe.
        </p>
    </div>

    @if ($cart->items->isEmpty())
        <div class="rounded-lg border border-ink/10 bg-white/90 p-8">
            <p class="text-ink/70">Não há itens para finalizar.</p>
            <a href="{{ route('catalog') }}" class="mp-btn-primary mt-4 inline-flex">Voltar ao catálogo</a>
        </div>
    @else
        <form wire:submit="placeOrder" class="grid items-start gap-6 lg:grid-cols-12 lg:gap-8">
            <div class="grid gap-5 sm:grid-cols-2 lg:col-span-8">
                <section class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5">
                    <h2 class="font-display text-xl font-bold">Dados do cliente</h2>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">Nome completo</span>
                        <input type="text" wire:model="customer_name" placeholder="Mariana Almeida" class="mp-input min-h-11">
                        @error('customer_name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">E-mail</span>
                        <input type="email" wire:model="customer_email" placeholder="mariana@empresa.com.br" class="mp-input min-h-11">
                        @error('customer_email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">WhatsApp / Telefone</span>
                        <input type="tel" wire:model="customer_phone" placeholder="(11) 98765-4321" class="mp-input min-h-11">
                    </label>
                </section>

                <section class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5">
                    <h2 class="font-display text-xl font-bold">Endereço de entrega</h2>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">CEP</span>
                        <input type="text" wire:model="shipping_postal_code" placeholder="01310-100" class="mp-input min-h-11">
                        @error('shipping_postal_code') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="col-span-2 flex flex-col gap-1">
                            <span class="text-xs font-semibold uppercase tracking-wide text-ink">Rua</span>
                            <input type="text" wire:model="shipping_street" placeholder="Av. Paulista" class="mp-input min-h-11">
                            @error('shipping_street') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </label>
                        <label class="col-span-1 flex flex-col gap-1">
                            <span class="text-xs font-semibold uppercase tracking-wide text-ink">Nº</span>
                            <input type="text" wire:model="shipping_number" placeholder="1000" class="mp-input min-h-11">
                        </label>
                    </div>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">Complemento</span>
                        <input type="text" wire:model="shipping_complement" class="mp-input min-h-11">
                    </label>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">Bairro</span>
                        <input type="text" wire:model="shipping_district" class="mp-input min-h-11">
                    </label>
                    <div class="grid grid-cols-3 gap-3">
                        <label class="col-span-2 flex flex-col gap-1">
                            <span class="text-xs font-semibold uppercase tracking-wide text-ink">Cidade</span>
                            <input type="text" wire:model="shipping_city" placeholder="São Paulo" class="mp-input min-h-11">
                            @error('shipping_city') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </label>
                        <label class="col-span-1 flex flex-col gap-1">
                            <span class="text-xs font-semibold uppercase tracking-wide text-ink">UF</span>
                            <input type="text" wire:model="shipping_state" maxlength="2" placeholder="SP" class="mp-input min-h-11 uppercase">
                            @error('shipping_state') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </label>
                    </div>
                    <label class="flex flex-col gap-1">
                        <span class="text-xs font-semibold uppercase tracking-wide text-ink">Observações</span>
                        <textarea wire:model="customer_notes" rows="3" class="mp-input"></textarea>
                    </label>
                </section>
            </div>

            <aside class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 lg:col-span-4">
                <h2 class="font-display text-xl font-bold">Resumo do pedido</h2>
                <div class="flex flex-col gap-3">
                    @foreach ($cart->items as $item)
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span>{{ $item->quantity }}x {{ $item->product->name }}</span>
                            <span class="tabular-nums">R$ {{ number_format($item->lineTotalCents() / 100, 2, ',', '.') }}</span>
                        </div>
                    @endforeach
                    <div class="flex items-center justify-between gap-3 border-t border-ink/10 pt-4">
                        <span class="text-lg font-bold">Total estimado</span>
                        <span class="font-display text-2xl font-bold tabular-nums">
                            R$ {{ number_format($subtotal / 100, 2, ',', '.') }}
                        </span>
                    </div>
                </div>

                @error('cart') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                <button type="submit" class="mp-btn-primary w-full justify-center">
                    Confirmar pedido (simulado)
                </button>
            </aside>
        </form>
    @endif
</div>
