<div class="flex flex-col gap-4">
    @guest
        <div class="flex flex-col gap-4">
            <p class="text-sm text-ink/60">
                Entre na sua conta para escolher o acabamento, enviar sua arte e adicionar observações de produção.
            </p>
            <div class="flex flex-col gap-2 sm:flex-row sm:items-center sm:gap-3">
                <a href="{{ route('login') }}" class="mp-btn-primary flex-1 justify-center">Entrar</a>
                <a href="{{ route('register') }}" class="mp-btn-ghost flex-1 justify-center">Criar conta</a>
            </div>
        </div>
    @else
        @foreach ($product->options as $option)
            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">{{ $option->name }}</span>
                <select
                    wire:model="selectedOptions.{{ $option->slug }}"
                    class="mp-input min-h-11"
                >
                    @foreach ($option->values as $value)
                        <option value="{{ $value->id }}">
                            {{ $value->label }}
                            @if ($value->price_adjustment_cents)
                                (@if($value->price_adjustment_cents > 0)+@endif R$ {{ number_format($value->price_adjustment_cents / 100, 2, ',', '.') }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('selectedOptions.'.$option->slug) <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </label>
        @endforeach

        @if ($product->allows_artwork_upload)
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Upload da arte</span>
                <label class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-ink px-5 py-2.5 text-sm font-semibold text-paper transition-colors hover:bg-ink-soft">
                    <span class="material-symbols-outlined text-[20px] text-mark-yellow" aria-hidden="true">upload_file</span>
                    <span wire:loading.remove wire:target="artwork">Selecionar arquivo</span>
                    <span wire:loading wire:target="artwork">Enviando...</span>
                    <input
                        type="file"
                        wire:model="artwork"
                        class="sr-only"
                        accept=".png,.jpg,.jpeg,.pdf,.svg"
                    >
                </label>
                @if ($artwork)
                    <p class="text-sm text-success">Arquivo pronto: {{ $artwork->getClientOriginalName() }}</p>
                @endif
                @error('artwork') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
        @endif

        @if ($product->allows_custom_text)
            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Observações / texto</span>
                <textarea
                    wire:model="customText"
                    rows="3"
                    class="mp-input"
                    placeholder="Ex.: Centralizar logo na frente e adicionar nome no verso"
                ></textarea>
                @error('customText') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </label>
        @endif

        <div class="flex flex-col items-stretch gap-3 sm:flex-row sm:items-end">
            <label class="flex w-full flex-col gap-1 sm:w-28">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Quantidade</span>
                <input
                    type="number"
                    min="1"
                    max="50"
                    wire:model="quantity"
                    class="mp-input min-h-11 tabular-nums"
                >
                @error('quantity') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </label>

            <button type="button" wire:click="addToCart" class="mp-btn-cyan flex-1 justify-center">
                Comprar
            </button>
        </div>
    @endguest
</div>
