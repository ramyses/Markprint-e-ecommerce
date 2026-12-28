<div class="px-4 py-4 sm:px-6 sm:py-6">
    @if ($flash)
        <div class="mb-4 rounded-md border border-mark-cyan/30 bg-mark-cyan/10 px-4 py-3 text-sm">
            {{ $flash }}
            @if ($lastQuote)
                <a href="{{ route('pos.quotes.receipt', $lastQuote) }}" target="_blank" class="ml-2 font-semibold underline">Imprimir orçamento</a>
            @endif
            @if ($lastOrder)
                <a href="{{ route('pos.orders.receipt', $lastOrder) }}" target="_blank" class="ml-2 font-semibold underline">Imprimir comprovante</a>
            @endif
        </div>
    @endif

    @error('sale')
        <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">{{ $message }}</div>
    @enderror

    <div class="grid gap-4 xl:grid-cols-12">
        <section class="mp-panel flex flex-col gap-4 p-4 xl:col-span-4">
            <div>
                <h1 class="font-display text-2xl font-bold">Caixa</h1>
                <p class="text-sm text-ink/60">Busque o produto, personalize e feche a venda ou o orçamento.</p>
            </div>

            <label class="block">
                <span class="mp-label">Produto ou SKU</span>
                <input type="search" wire:model.live.debounce.250ms="productQuery" class="mp-input min-h-11" placeholder="Caneca, chaveiro, CAN-325...">
            </label>

            <div class="grid max-h-[28rem] grid-cols-2 gap-2 overflow-y-auto">
                @forelse ($products as $product)
                    <button
                        type="button"
                        wire:click="selectProduct({{ $product->id }})"
                        wire:key="product-{{ $product->id }}"
                        @class([
                            'rounded-lg border p-3 text-left transition-colors',
                            'border-mark-yellow bg-mark-yellow/20' => $selectedProductId === $product->id,
                            'border-ink/10 bg-white hover:border-ink/40' => $selectedProductId !== $product->id,
                        ])
                    >
                        <p class="text-sm font-semibold leading-snug">{{ $product->name }}</p>
                        <p class="mt-1 font-mono text-xs text-ink/50">{{ $product->sku }}</p>
                        <p class="mt-2 text-sm font-semibold">{{ $product->formattedPrice() }}</p>
                        <p class="text-xs text-ink/50">Estoque {{ $product->track_stock ? $product->stock : 'livre' }}</p>
                    </button>
                @empty
                    <p class="col-span-2 text-sm text-ink/60">Nenhum produto encontrado.</p>
                @endforelse
            </div>

            @if ($selectedProduct)
                <div class="space-y-3 border-t border-ink/10 pt-4">
                    <h2 class="font-display text-lg font-bold">{{ $selectedProduct->name }}</h2>

                    @foreach ($selectedProduct->options as $option)
                        <label class="block" wire:key="option-{{ $option->id }}">
                            <span class="mp-label">{{ $option->name }}</span>
                            <select wire:model="selectedOptions.{{ $option->slug }}" class="mp-input min-h-11">
                                @foreach ($option->values as $value)
                                    <option value="{{ $value->id }}">
                                        {{ $value->label }}
                                        @if ($value->price_adjustment_cents)
                                            ({{ $value->price_adjustment_cents > 0 ? '+' : '' }} R$ {{ number_format($value->price_adjustment_cents / 100, 2, ',', '.') }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </label>
                    @endforeach
                    @error('selectedOptions') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

                    @if ($selectedProduct->allows_custom_text)
                        <label class="block" wire:key="custom-text-{{ $formNonce }}">
                            <span class="mp-label">Texto personalizado</span>
                            <input type="text" wire:model="customText" class="mp-input min-h-11" maxlength="500">
                        </label>
                    @endif

                    @if ($selectedProduct->allows_artwork_upload)
                        <label class="block" wire:key="artwork-{{ $formNonce }}">
                            <span class="mp-label">Arte (PNG, JPG ou PDF)</span>
                            <input type="file" wire:model="artwork" class="mp-input min-h-11" accept=".png,.jpg,.jpeg,.pdf">
                            @error('artwork') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                        </label>
                    @endif

                    <label class="block" wire:key="quantity-{{ $formNonce }}">
                        <span class="mp-label">Quantidade</span>
                        <input type="number" min="1" max="5000" wire:model="quantity" class="mp-input min-h-11">
                        @error('quantity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>

                    <button type="button" wire:click="addItem" class="mp-btn-primary w-full">Adicionar item</button>
                </div>
            @endif
        </section>

        <section class="mp-panel flex flex-col gap-4 p-4 xl:col-span-4">
            <div class="flex items-center justify-between gap-3">
                <h2 class="font-display text-xl font-bold">Itens</h2>
                <button type="button" wire:click="clearSale" class="text-sm font-semibold text-ink/60 hover:text-ink">Limpar</button>
            </div>

            @forelse ($items as $item)
                <div class="rounded-lg border border-ink/10 p-3" wire:key="{{ $item['key'] }}">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <p class="font-semibold">{{ $item['product_name'] }}</p>
                            <p class="font-mono text-xs text-ink/50">{{ $item['sku'] }}</p>
                        </div>
                        <button type="button" wire:click="removeItem('{{ $item['key'] }}')" class="text-sm text-red-700">Remover</button>
                    </div>
                    @if (! empty($item['personalization']))
                        <ul class="mt-2 text-sm text-ink/70">
                            @foreach ($item['personalization'] as $option)
                                <li>{{ $option['option'] }}: {{ $option['label'] }}</li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($item['custom_text'])
                        <p class="mt-1 text-sm"><strong>Texto:</strong> {{ $item['custom_text'] }}</p>
                    @endif
                    <div class="mt-3 flex items-center justify-between gap-3">
                        <input
                            type="number"
                            min="1"
                            max="5000"
                            value="{{ $item['quantity'] }}"
                            wire:change="updateItemQuantity('{{ $item['key'] }}', $event.target.value)"
                            class="mp-input min-h-11 w-24"
                        >
                        <p class="font-semibold">R$ {{ number_format($item['total_cents'] / 100, 2, ',', '.') }}</p>
                    </div>
                </div>
            @empty
                <p class="text-sm text-ink/60">Nenhum item no caixa.</p>
            @endforelse
            @error('items') <p class="text-sm text-red-600">{{ $message }}</p> @enderror

            <div class="mt-auto border-t border-ink/10 pt-4">
                <div class="flex items-center justify-between">
                    <span class="text-sm text-ink/60">Total</span>
                    <strong class="font-display text-2xl">R$ {{ number_format($subtotalCents / 100, 2, ',', '.') }}</strong>
                </div>
            </div>

            <div>
                <h3 class="mb-2 text-sm font-semibold">Orçamentos abertos</h3>
                <div class="space-y-2">
                    @forelse ($openQuotes as $quote)
                        <button
                            type="button"
                            wire:click="loadQuote({{ $quote->id }})"
                            wire:key="quote-{{ $quote->id }}"
                            class="flex w-full items-center justify-between rounded-md border border-ink/10 px-3 py-2 text-left text-sm hover:border-ink/40"
                        >
                            <span>
                                <span class="font-mono">{{ $quote->number }}</span>
                                · {{ $quote->displayCustomer() }}
                            </span>
                            <span>{{ $quote->formattedTotal() }}</span>
                        </button>
                    @empty
                        <p class="text-sm text-ink/60">Nenhum orçamento em rascunho.</p>
                    @endforelse
                </div>
            </div>
        </section>

        <section class="mp-panel flex flex-col gap-4 p-4 xl:col-span-4">
            <h2 class="font-display text-xl font-bold">Cliente</h2>

            <label class="block">
                <span class="mp-label">Buscar empresa ou contato</span>
                <input type="search" wire:model.live.debounce.250ms="customerQuery" class="mp-input min-h-11" placeholder="CNPJ, WhatsApp, razão social">
            </label>

            <div class="max-h-40 space-y-1 overflow-y-auto">
                @foreach ($customers as $customer)
                    <button
                        type="button"
                        wire:click="selectCustomer({{ $customer->id }})"
                        wire:key="customer-{{ $customer->id }}"
                        class="flex w-full items-center justify-between rounded-md border border-ink/10 px-3 py-2 text-left text-sm hover:border-ink/40"
                    >
                        <span>{{ $customer->displayName() }}</span>
                        <span class="font-mono text-xs text-ink/50">{{ $customer->formattedDocument() ?: $customer->phone }}</span>
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-2 gap-2">
                @foreach ($customerTypes as $type)
                    <button
                        type="button"
                        wire:click="$set('customerType', '{{ $type->value }}')"
                        @class([
                            'min-h-11 rounded border text-sm font-semibold',
                            'border-ink bg-ink text-paper' => $customerType === $type->value,
                            'border-ink/15 bg-white' => $customerType !== $type->value,
                        ])
                    >
                        {{ $type->label() }}
                    </button>
                @endforeach
            </div>

            <div class="space-y-3" wire:key="customer-fields-{{ $formNonce }}-{{ $customerType }}">
                @if ($customerType === 'company')
                    <label class="block">
                        <span class="mp-label">Razão social</span>
                        <input type="text" wire:model="companyName" class="mp-input min-h-11">
                        @error('companyName') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                    <label class="block">
                        <span class="mp-label">Nome fantasia</span>
                        <input type="text" wire:model="tradeName" class="mp-input min-h-11">
                    </label>
                    <label class="block">
                        <span class="mp-label">CNPJ</span>
                        <input type="text" wire:model="document" class="mp-input min-h-11" placeholder="00.000.000/0001-00">
                        @error('document') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                @else
                    <label class="block">
                        <span class="mp-label">CPF (opcional)</span>
                        <input type="text" wire:model="document" class="mp-input min-h-11">
                        @error('document') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                    </label>
                @endif

                <label class="block">
                    <span class="mp-label">Contato</span>
                    <input type="text" wire:model="customerName" class="mp-input min-h-11">
                    @error('customerName') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="block">
                    <span class="mp-label">WhatsApp</span>
                    <input type="text" wire:model="customerPhone" class="mp-input min-h-11">
                </label>
                <label class="block">
                    <span class="mp-label">E-mail (opcional)</span>
                    <input type="email" wire:model="customerEmail" class="mp-input min-h-11">
                    @error('customerEmail') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>
            </div>

            <div class="grid grid-cols-2 gap-2">
                @foreach ($fulfillmentTypes as $type)
                    <button
                        type="button"
                        wire:click="$set('fulfillment', '{{ $type->value }}')"
                        @class([
                            'min-h-11 rounded border text-sm font-semibold',
                            'border-ink bg-ink text-paper' => $fulfillment === $type->value,
                            'border-ink/15 bg-white' => $fulfillment !== $type->value,
                        ])
                    >
                        {{ $type->label() }}
                    </button>
                @endforeach
            </div>

            <div class="grid grid-cols-3 gap-2">
                @foreach ($paymentMethods as $method)
                    <button
                        type="button"
                        wire:click="$set('paymentMethod', '{{ $method->value }}')"
                        @class([
                            'min-h-11 rounded border text-sm font-semibold',
                            'border-ink bg-ink text-paper' => $paymentMethod === $method->value,
                            'border-ink/15 bg-white' => $paymentMethod !== $method->value,
                        ])
                    >
                        {{ $method->label() }}
                    </button>
                @endforeach
            </div>

            <label class="block" wire:key="notes-{{ $formNonce }}">
                <span class="mp-label">Observações</span>
                <textarea wire:model="notes" rows="3" class="mp-input"></textarea>
            </label>

            <div class="grid gap-2">
                <button type="button" wire:click="saveQuote" class="mp-btn-ghost w-full">Salvar orçamento</button>
                <button type="button" wire:click="completeSale" class="mp-btn-primary w-full">Cobrar e fechar venda</button>
                @if ($quoteId)
                    <button type="button" wire:click="cancelQuote" class="text-sm font-semibold text-red-700">Cancelar orçamento aberto</button>
                @endif
            </div>
        </section>
    </div>
</div>
