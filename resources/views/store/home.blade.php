@extends('layouts.store')

@section('title', 'MarkPrint Design — Papelaria personalizada')

@section('content')
{{-- Hero / banners --}}
<section
    class="relative overflow-hidden border-b border-white/10 bg-ink text-paper"
    style="background-image: radial-gradient(circle at 12% 25%, rgba(42, 212, 255, 0.14), transparent 40%), radial-gradient(circle at 82% 65%, rgba(255, 45, 155, 0.14), transparent 42%);"
    x-data="{
        active: 0,
        total: {{ count($banners) }},
        timer: null,
        next() { this.active = (this.active + 1) % this.total },
        prev() { this.active = (this.active - 1 + this.total) % this.total },
        go(i) { this.active = i; this.restart() },
        restart() {
            clearInterval(this.timer)
            if (this.total < 2) return
            this.timer = setInterval(() => this.next(), 6000)
        }
    }"
    x-init="restart()"
    @mouseenter="clearInterval(timer)"
    @mouseleave="restart()"
>
    <div class="mp-container relative py-12 lg:py-20">
        @foreach ($banners as $index => $banner)
            <div
                x-show="active === {{ $index }}"
                @if ($index === 0)
                    style="display: block;"
                @else
                    x-cloak
                @endif
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                class="relative"
            >
                <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
                    <div class="flex min-w-0 flex-col gap-4 lg:col-span-7 lg:gap-6">
                        <div class="flex flex-col gap-4">
                            <span class="text-xs font-semibold uppercase tracking-[0.22em] text-mark-yellow sm:text-sm">
                                {{ $banner['eyebrow'] }}
                            </span>
                            @if ($index === 0)
                                <h1 class="max-w-3xl break-words font-sans text-3xl font-bold leading-snug tracking-tight text-balance sm:text-4xl lg:text-5xl lg:leading-tight">
                                    {{ $banner['title'] }}
                                </h1>
                            @else
                                <h2 class="max-w-3xl break-words font-sans text-3xl font-bold leading-snug tracking-tight text-balance sm:text-4xl lg:text-5xl lg:leading-tight">
                                    {{ $banner['title'] }}
                                </h2>
                            @endif
                            <p class="max-w-xl text-sm text-pretty text-paper/70 sm:text-base lg:text-lg">
                                {{ $banner['text'] }}
                            </p>
                        </div>

                        @if (! empty($banner['price']))
                            <span class="font-display text-2xl font-bold tabular-nums text-mark-yellow">{{ $banner['price'] }}</span>
                        @endif
                    </div>

                    <div class="flex items-center justify-center lg:col-span-5 lg:justify-end">
                        @if (($banner['image_fit'] ?? 'contain') === 'cover')
                            <div class="aspect-square w-full max-w-md overflow-hidden rounded-lg bg-ink-soft">
                                <img src="{{ $banner['image'] }}" alt="{{ $banner['title'] }}" class="h-full w-full object-cover">
                            </div>
                        @else
                            <img
                                src="{{ $banner['image'] }}"
                                alt="{{ $banner['title'] }}"
                                class="h-auto w-48 object-contain sm:w-72 lg:w-80"
                            >
                        @endif
                    </div>
                </div>

                @if (! empty($banner['url']))
                    <a
                        href="{{ $banner['url'] }}"
                        class="absolute inset-0 z-10 rounded-sm focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-mark-yellow"
                        aria-label="{{ $banner['title'] }}"
                    ></a>
                @endif
            </div>
        @endforeach

        @if (count($banners) > 1)
            <div class="relative z-20 mt-8 flex items-center justify-between gap-4">
                <div class="flex items-center gap-2" role="tablist" aria-label="Banners">
                    @foreach ($banners as $index => $banner)
                        <button
                            type="button"
                            class="h-1.5 rounded-full transition-all"
                            :class="active === {{ $index }} ? 'w-6 bg-mark-yellow' : 'w-2.5 bg-white/25'"
                            @click="go({{ $index }})"
                            aria-label="Ir para banner {{ $index + 1 }}"
                        ></button>
                    @endforeach
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button type="button" @click="prev(); restart()" aria-label="Banner anterior" class="inline-flex size-10 items-center justify-center rounded-md border border-white/20 text-paper transition-colors hover:border-mark-yellow hover:text-mark-yellow">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                    </button>
                    <button type="button" @click="next(); restart()" aria-label="Próximo banner" class="inline-flex size-10 items-center justify-center rounded-md border border-white/20 text-paper transition-colors hover:border-mark-yellow hover:text-mark-yellow">
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            </div>
        @endif
    </div>
</section>

{{-- Carrossel --}}
<section
    class="border-b border-ink/10 bg-paper text-ink"
    x-data="{
        active: 0,
        slides: {{ Js::from($carousel) }},
        timer: null,
        next() { this.active = (this.active + 1) % this.slides.length },
        prev() { this.active = (this.active - 1 + this.slides.length) % this.slides.length },
        go(i) { this.active = i; this.restart() },
        restart() {
            clearInterval(this.timer)
            this.timer = setInterval(() => this.next(), 5200)
        }
    }"
    x-init="restart()"
    @mouseenter="clearInterval(timer)"
    @mouseleave="restart()"
>
    <div class="mp-container flex flex-col gap-6 py-12 sm:gap-8 sm:py-16">
        <div class="flex items-end justify-between gap-4">
            <div class="flex min-w-0 flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-mark-magenta">Em destaque</span>
                <h2 class="font-display text-2xl font-bold sm:text-3xl">Escolhas da MarkPrint</h2>
            </div>
            <div class="flex shrink-0 items-center gap-2">
                <button type="button" @click="prev()" aria-label="Slide anterior" class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-ink/15 text-ink transition-colors hover:border-ink hover:bg-white">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </button>
                <button type="button" @click="next()" aria-label="Próximo slide" class="inline-flex h-11 w-11 items-center justify-center rounded-md border border-ink/15 text-ink transition-colors hover:border-ink hover:bg-white">
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </button>
            </div>
        </div>

        <div class="overflow-hidden rounded-lg border border-ink/10 bg-ink text-paper">
            <template x-for="(slide, index) in slides" :key="index">
                <article
                    x-show="active === index"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0"
                    x-transition:enter-end="opacity-100"
                    class="grid items-stretch lg:grid-cols-12"
                >
                    <div class="aspect-square overflow-hidden bg-ink-soft lg:col-span-5">
                        <img :src="slide.image" :alt="slide.title" class="h-full w-full object-cover">
                    </div>
                    <div class="flex flex-col justify-center gap-5 p-6 sm:gap-6 sm:p-10 lg:col-span-7">
                        <div class="flex flex-col gap-2 sm:gap-3">
                            <span class="text-xs font-semibold uppercase tracking-[0.18em] text-mark-cyan" x-text="slide.eyebrow"></span>
                            <h3 class="break-words font-display text-xl font-bold leading-snug sm:text-3xl" x-text="slide.title"></h3>
                            <p class="max-w-prose text-sm text-paper/70 sm:text-base" x-text="slide.text"></p>
                        </div>
                        <div class="flex flex-wrap items-center justify-between gap-4 border-t border-white/10 pt-4 sm:justify-start sm:gap-6">
                            <template x-if="slide.price">
                                <span class="font-display text-xl font-bold tabular-nums text-mark-yellow sm:text-2xl" x-text="slide.price"></span>
                            </template>
                            <a :href="slide.url" class="mp-btn-primary min-h-11" x-text="slide.cta"></a>
                        </div>
                    </div>
                </article>
            </template>
        </div>

        <div class="flex items-center justify-center gap-2" role="tablist" aria-label="Navegação do carrossel">
            <template x-for="(slide, index) in slides" :key="'dot-'+index">
                <button
                    type="button"
                    class="h-1.5 rounded-full transition-all"
                    :class="active === index ? 'w-6 bg-mark-yellow' : 'w-2.5 bg-ink/20'"
                    @click="go(index)"
                    :aria-label="'Ir para slide ' + (index + 1)"
                ></button>
            </template>
        </div>
    </div>
</section>

{{-- Pedir arte --}}
<section id="pedir-arte" class="mp-brand-gradient-soft border-b border-ink/10 text-ink">
    <div class="mp-container flex flex-col gap-6 py-12 sm:flex-row sm:items-center sm:justify-between sm:gap-10 sm:py-16">
        <div class="flex max-w-2xl flex-col gap-3">
            <span class="text-xs font-semibold uppercase tracking-[0.22em] text-mark-magenta">Arte sob encomenda</span>
            <h2 class="font-sans text-2xl font-bold leading-snug tracking-tight text-balance sm:text-3xl">
                Precisa de uma arte do zero?
            </h2>
        </div>
        <a href="{{ route('art-requests.create') }}" class="mp-btn-gradient min-h-11 w-full shrink-0 justify-center sm:w-auto">
            Pedir arte
        </a>
    </div>
</section>

{{-- Categorias --}}
<section class="border-b border-ink/10 bg-paper">
    <div class="mp-container flex flex-col gap-8 py-12 sm:py-16">
        <div class="flex flex-col gap-2">
            <h2 class="font-display text-2xl font-bold sm:text-3xl">Categorias</h2>
            <p class="text-sm text-ink/60 sm:text-base">Escolha a linha ideal para personalizar com a sua identidade.</p>
        </div>

        {{-- Categorias em círculos (todas as telas) --}}
        <div
            class="flex flex-col gap-3"
            x-data="{
                step: 120,
                prev() { this.$refs.track?.scrollBy({ left: -this.step, behavior: 'smooth' }) },
                next() { this.$refs.track?.scrollBy({ left: this.step, behavior: 'smooth' }) },
            }"
        >
            <div class="flex items-center justify-end gap-2 sm:hidden">
                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-md border border-ink/15 text-ink transition hover:border-ink hover:bg-white"
                    @click="prev()"
                    aria-label="Categorias anteriores"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                </button>
                <button
                    type="button"
                    class="inline-flex size-10 items-center justify-center rounded-md border border-ink/15 text-ink transition hover:border-ink hover:bg-white"
                    @click="next()"
                    aria-label="Próximas categorias"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                </button>
            </div>

            <div class="min-w-0 -mx-4 sm:mx-0">
                <div
                    x-ref="track"
                    class="flex gap-4 overflow-x-auto overscroll-x-contain px-4 pb-1 [scrollbar-width:none] sm:flex-wrap sm:justify-center sm:gap-6 sm:overflow-visible sm:px-0 lg:gap-8 [&::-webkit-scrollbar]:hidden"
                    role="list"
                    aria-label="Categorias"
                >
                    @foreach ($categories as $category)
                        @php
                            $categoryImage = \App\Support\ProductVisual::relativePath($category->slug);
                            $categoryImageUrl = $categoryImage
                                ? asset($categoryImage)
                                : asset('brand/LOGO COLORIDA SEM FUNDO.png');
                        @endphp
                        <a
                            href="{{ route('catalog', ['categoria' => $category->slug]) }}"
                            role="listitem"
                            class="flex w-[5.5rem] shrink-0 flex-col items-center gap-2 text-center sm:w-24 lg:w-28"
                        >
                            <span class="size-[5.5rem] overflow-hidden rounded-full border-2 border-ink/10 bg-ink transition hover:border-mark-yellow sm:size-24 lg:size-28">
                                <img
                                    src="{{ $categoryImageUrl }}"
                                    alt="{{ $category->name }}"
                                    class="h-full w-full object-cover"
                                >
                            </span>
                            <span class="line-clamp-2 text-xs font-semibold leading-tight text-ink sm:text-sm">{{ $category->name }}</span>
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Destaques --}}
<section id="destaques" class="bg-paper">
    <div
        class="mp-container flex flex-col gap-8 py-12 sm:py-16"
        x-data="{
            step() {
                const track = this.$refs.track
                const card = track?.querySelector('[data-destaque-card]')
                if (! track || ! card) return 280
                const styles = getComputedStyle(track)
                const gap = parseFloat(styles.columnGap || styles.gap || '0') || 0
                return card.getBoundingClientRect().width + gap
            },
            prev() { this.$refs.track?.scrollBy({ left: -this.step(), behavior: 'smooth' }) },
            next() { this.$refs.track?.scrollBy({ left: this.step(), behavior: 'smooth' }) },
        }"
    >
        <div class="flex items-end justify-between gap-4">
            <div class="flex flex-col gap-2">
                <h2 class="font-display text-2xl font-bold sm:text-3xl">Destaques</h2>
                <p class="text-sm text-ink/60 sm:text-base">Prontos para receber a sua arte ou pedido sob medida.</p>
            </div>

            @if ($featured->count() > 1)
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-md border border-ink/15 text-ink transition hover:border-ink hover:bg-white"
                        @click="prev()"
                        aria-label="Produtos anteriores"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_left</span>
                    </button>
                    <button
                        type="button"
                        class="inline-flex size-10 items-center justify-center rounded-md border border-ink/15 text-ink transition hover:border-ink hover:bg-white"
                        @click="next()"
                        aria-label="Próximos produtos"
                    >
                        <span class="material-symbols-outlined text-[20px]" aria-hidden="true">chevron_right</span>
                    </button>
                </div>
            @endif
        </div>

        <div class="min-w-0">
            <div
                x-ref="track"
                class="mp-product-carousel pb-1"
                role="list"
                aria-label="Produtos em destaque"
            >
                @foreach ($featured as $product)
                    <div
                        data-destaque-card
                        role="listitem"
                        class="mp-product-carousel-item"
                    >
                        <x-store.product-card :product="$product" class="h-full bg-white/90" />
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

@if ($promotions->isNotEmpty())
    {{-- Promoções --}}
    <section id="promocoes" class="border-t border-ink/10 bg-paper-muted">
        <div class="mp-container flex flex-col gap-8 py-12 sm:py-16">
            <div class="flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-[0.22em] text-mark-magenta">Ofertas</span>
                <h2 class="font-display text-2xl font-bold sm:text-3xl">Produtos em promoção</h2>
                <p class="text-sm text-ink/60 sm:text-base">Preços especiais por tempo limitado — personalize com a sua arte.</p>
            </div>

            <div class="grid grid-cols-2 gap-3 sm:gap-5 lg:grid-cols-4">
                @foreach ($promotions as $product)
                    <x-store.product-card :product="$product" promotion class="bg-white" />
                @endforeach
            </div>
        </div>
    </section>
@endif
@endsection
