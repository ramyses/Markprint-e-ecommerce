@extends('layouts.store')

@section('title', 'Catálogo — MarkPrint Design')

@section('content')
<div class="mp-container flex flex-col gap-10 py-10 sm:gap-12 sm:py-12">
    <section class="flex flex-col gap-6">
        <div class="flex flex-col gap-1">
            <h1 class="font-display text-3xl font-bold sm:text-4xl">Catálogo</h1>
            <p class="text-sm text-ink/60 sm:text-base">Produtos personalizáveis com prévia da arte antes da produção.</p>
        </div>

        <form method="get" class="grid grid-cols-1 items-end gap-4 rounded-lg border border-ink/10 bg-white/90 p-4 sm:grid-cols-12 sm:gap-4">
            <label class="flex flex-col gap-1 sm:col-span-6">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Buscar produto</span>
                <div class="relative flex items-center">
                    <span class="material-symbols-outlined pointer-events-none absolute left-3 text-[20px] text-ink/45" aria-hidden="true">search</span>
                    <input
                        type="search"
                        name="q"
                        value="{{ $search }}"
                        placeholder="Canecas, caixas, sacolas, topos..."
                        class="mp-input min-h-11 pl-10"
                    >
                </div>
            </label>

            <label class="flex flex-col gap-1 sm:col-span-4">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Categoria</span>
                <select name="categoria" class="mp-input min-h-11">
                    <option value="">Todas as categorias</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->slug }}" @selected($activeCategory === $category->slug)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </label>

            <div class="sm:col-span-2">
                <button type="submit" class="mp-btn-primary w-full">Filtrar</button>
            </div>
        </form>
    </section>

    <section aria-label="Lista de produtos" class="flex flex-col gap-6">
        <div class="grid grid-cols-1 items-stretch gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($products as $product)
                <x-store.product-card :product="$product" show-category heading="h2" />
            @empty
                <p class="col-span-full py-10 text-center text-base text-ink/60">
                    Nenhum produto encontrado para o filtro selecionado.
                </p>
            @endforelse
        </div>

        <div>
            {{ $products->withQueryString()->links() }}
        </div>
    </section>
</div>
@endsection
