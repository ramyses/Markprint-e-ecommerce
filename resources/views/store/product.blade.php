@extends('layouts.store')

@section('title', $product->name.' — MarkPrint Design')

@section('content')
@php
    $gallery = collect(\App\Support\ProductVisual::galleryMedia($product));
    $hasGallery = $gallery->isNotEmpty();
@endphp

<div class="mp-container flex flex-col gap-10 py-8 sm:gap-12 sm:py-10">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-1 text-sm text-ink/55">
        <a href="{{ route('home') }}" class="hover:text-ink">Início</a>
        <span aria-hidden="true">/</span>
        <a href="{{ route('catalog') }}" class="hover:text-ink">Catálogo</a>
        @if ($product->category)
            <span aria-hidden="true">/</span>
            <a href="{{ route('catalog', ['categoria' => $product->category->slug]) }}" class="font-semibold text-ink">
                {{ $product->category->name }}
            </a>
        @endif
    </nav>

    <div class="grid items-start gap-8 lg:grid-cols-12 lg:gap-12">
        <section aria-label="Galeria do produto" class="flex flex-col gap-4 lg:col-span-6">
            @if ($hasGallery)
                <div
                    x-data="{ active: 0, items: {{ Js::from($gallery->values()->all()) }} }"
                    class="flex flex-col gap-4"
                >
                    <div class="relative aspect-square w-full overflow-hidden rounded-lg border border-ink/10 bg-ink">
                        <template x-if="items[active]?.type === 'video'">
                            <video
                                :src="items[active].url"
                                class="h-full w-full object-cover"
                                controls
                                playsinline
                                :aria-label="'Vídeo de {{ $product->name }}'"
                            ></video>
                        </template>
                        <template x-if="items[active]?.type !== 'video'">
                            <img
                                :src="items[active].url"
                                alt="{{ $product->name }}"
                                class="h-full w-full object-cover"
                            >
                        </template>
                    </div>
                    @if ($gallery->count() > 1)
                        <div class="grid w-1/2 grid-cols-4 gap-2">
                            @foreach ($gallery as $index => $item)
                                <button
                                    type="button"
                                    @click="active = {{ $index }}"
                                    class="aspect-square overflow-hidden rounded-md border bg-ink"
                                    :class="active === {{ $index }} ? 'border-2 border-mark-yellow' : 'border border-ink/15'"
                                    aria-label="{{ ($item['type'] ?? 'image') === 'video' ? 'Vídeo' : 'Foto' }} {{ $index + 1 }}"
                                >
                                    @if (($item['type'] ?? 'image') === 'video')
                                        <video src="{{ $item['url'] }}" class="h-full w-full object-cover" muted playsinline preload="metadata"></video>
                                    @else
                                        <img src="{{ $item['url'] }}" alt="" class="h-full w-full object-cover">
                                    @endif
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>
            @else
                <div class="relative flex aspect-square w-full items-center justify-center overflow-hidden rounded-lg border border-ink/10 bg-ink">
                    <div class="flex flex-col items-center justify-center gap-4 p-8 text-center">
                        <img src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}" alt="MarkPrint Design" class="w-48 h-auto object-contain">
                        <span class="font-semibold text-paper">{{ $product->name }}</span>
                    </div>
                </div>
            @endif
        </section>

        <section aria-label="Detalhes e personalização" class="flex flex-col gap-6 lg:col-span-6">
            <div class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-widest text-ink/45">
                    {{ $product->category?->name ?? 'MarkPrint' }}
                </span>
                <h1 class="font-display text-2xl font-bold text-balance sm:text-3xl">{{ $product->name }}</h1>
                @if ($product->sku)
                    <span class="font-mono text-xs text-ink/45">SKU: {{ $product->sku }}</span>
                @endif
            </div>

            <div class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5">
                <div class="flex items-baseline justify-between gap-4">
                    <span class="font-display text-3xl font-bold tabular-nums sm:text-4xl">{{ $product->formattedPrice() }}</span>
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink/45">unidade</span>
                </div>
                <div class="flex flex-col gap-2 border-t border-ink/10 pt-4">
                    <div class="flex items-center gap-2 text-ink/60">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">visibility</span>
                        <span class="text-sm">Prévia da arte antes da produção</span>
                    </div>
                    <div class="flex items-center gap-2 text-ink/60">
                        <span class="material-symbols-outlined text-[18px]" aria-hidden="true">info</span>
                        <span class="text-sm">Checkout simulado na fase atual</span>
                    </div>
                </div>
            </div>

            <article class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5">
                <header>
                    <h2 class="text-lg font-bold">Personalize do seu jeito</h2>
                </header>
                <livewire:store.product-configurator :product="$product" />
            </article>
        </section>
    </div>

    <section class="flex flex-col items-center gap-2 border-t border-ink/10 pt-8 text-center">
        <h2 class="font-display text-xl font-bold sm:text-2xl">Por que esse produto</h2>
        <div class="mx-auto max-w-prose space-y-3 text-sm text-pretty text-ink/65 sm:text-base">
            @foreach (preg_split("/\n+/", trim($product->description ?? $product->short_description ?? '')) as $paragraph)
                @if (filled($paragraph))
                    <p>{{ $paragraph }}</p>
                @endif
            @endforeach
        </div>
    </section>

    @if ($related->isNotEmpty())
        <section class="flex flex-col gap-6 border-t border-ink/10 pt-8">
            <h2 class="font-display text-xl font-bold sm:text-2xl">Produtos relacionados</h2>
            <div class="grid grid-cols-1 items-stretch gap-5 min-[480px]:grid-cols-2 lg:grid-cols-4">
                @foreach ($related as $item)
                    <x-store.product-card :product="$item" show-category />
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
