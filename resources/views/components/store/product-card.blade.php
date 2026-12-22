@props([
    'product',
    'promotion' => false,
    'showCategory' => false,
    'heading' => 'h3',
])

@php
    $image = \App\Support\ProductVisual::urlForProduct($product);
    $url = route('products.show', $product);
    $titleTag = in_array($heading, ['h2', 'h3'], true) ? $heading : 'h3';
@endphp

<article {{ $attributes->merge(['class' => 'group flex h-full flex-col overflow-hidden rounded-lg border border-outline-variant/80 bg-white/90 transition duration-state ease-out hover:border-ink']) }}>
    <a href="{{ $url }}" class="relative block aspect-square overflow-hidden bg-ink focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
        @if ($image)
            <img
                src="{{ $image }}"
                alt="{{ $product->name }}"
                class="h-full w-full object-cover transition duration-300 group-hover:scale-[1.03]"
            >
        @else
            <div class="flex h-full items-center justify-center bg-gradient-to-br from-mark-cyan/20 via-transparent to-mark-magenta/25 p-6">
                <img src="{{ asset('brand/LOGO COLORIDA SEM FUNDO.png') }}" alt="" class="max-h-24 w-auto object-contain opacity-90">
            </div>
        @endif

        @if ($promotion)
            <span class="absolute left-3 top-3 rounded-sm bg-mark-magenta px-2 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-white">
                Promoção
            </span>
        @elseif ($showCategory && $product->category)
            <span class="absolute left-2 top-2 rounded-sm bg-mark-yellow px-2 py-1 text-[0.65rem] font-semibold uppercase tracking-wider text-ink">
                {{ $product->category->name }}
            </span>
        @endif
    </a>

    <div class="flex flex-1 flex-col justify-between gap-3 p-4 sm:p-5">
        <a href="{{ $url }}" class="block focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow">
            <{{ $titleTag }} class="font-semibold leading-snug group-hover:underline {{ $titleTag === 'h2' ? 'text-lg font-bold' : '' }}">
                {{ $product->name }}
            </{{ $titleTag }}>
            @if ($product->short_description)
                <p class="line-clamp-2 pt-1 text-sm text-ink/55">{{ $product->short_description }}</p>
            @endif
        </a>

        <div class="flex flex-col gap-3">
            <div class="flex flex-wrap items-baseline gap-2">
                <span @class([
                    'font-display text-lg font-bold tabular-nums',
                    'text-mark-magenta' => $promotion,
                ])>{{ $product->formattedPrice() }}</span>
                @if ($promotion && $product->formattedCompareAtPrice())
                    <span class="text-sm tabular-nums text-ink/45 line-through">{{ $product->formattedCompareAtPrice() }}</span>
                @endif
            </div>

            <a
                href="{{ $url }}"
                class="mp-btn-cyan min-h-10 w-full justify-center px-3 py-2 text-sm"
            >
                Comprar
            </a>
        </div>
    </div>
</article>
