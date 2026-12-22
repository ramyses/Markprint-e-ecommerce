@extends('layouts.store')

@section('title', 'Minha conta — MarkPrint Design')

@section('content')
@php
    $navItem = function (string $key, string $icon, string $label) use ($section) {
        $active = $section === $key;
        $classes = $active
            ? 'bg-ink text-mark-yellow'
            : 'text-ink hover:bg-paper-muted';

        return [
            'url' => route('account', ['secao' => $key]),
            'icon' => $icon,
            'label' => $label,
            'classes' => $classes,
            'active' => $active,
        ];
    };

    $items = [
        $navItem('pedidos', 'receipt_long', 'Meus pedidos'),
        $navItem('artes', 'brush', 'Pedidos de arte'),
        $navItem('dados', 'person', 'Meus dados'),
        $navItem('endereco', 'location_on', 'Endereço de entrega'),
        $navItem('senha', 'lock', 'Alterar senha'),
    ];
@endphp

<div class="mp-container grid items-start gap-8 py-8 sm:py-12 lg:grid-cols-12 lg:gap-12">
    <aside class="flex flex-col gap-1 rounded-lg border border-ink/10 bg-white/90 p-3 lg:col-span-4">
        <div class="mb-2 flex flex-col gap-1 border-b border-ink/10 px-3 py-3">
            <span class="text-base font-semibold">{{ $user->name }}</span>
            <span class="text-sm text-ink/55">{{ $user->email }}</span>
        </div>

        @foreach ($items as $item)
            <a
                href="{{ $item['url'] }}"
                @class(['flex w-full items-center gap-2 rounded-md px-4 py-2.5 text-sm font-semibold transition-colors', $item['classes']])
                @if ($item['active']) aria-current="page" @endif
            >
                <span class="material-symbols-outlined text-[20px]" aria-hidden="true">{{ $item['icon'] }}</span>
                <span>{{ $item['label'] }}</span>
            </a>
        @endforeach

        <div class="mt-2 border-t border-ink/10 pt-2">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button
                    type="submit"
                    class="flex w-full items-center gap-2 rounded-md px-4 py-2.5 text-sm font-semibold text-red-700 transition-colors hover:bg-red-700 hover:text-white"
                >
                    <span class="material-symbols-outlined text-[20px]" aria-hidden="true">logout</span>
                    <span>Sair da conta</span>
                </button>
            </form>
        </div>
    </aside>

    <div class="flex flex-col gap-6 lg:col-span-8">
        @if (session('status'))
            <div class="rounded-md border border-emerald-700/20 bg-emerald-700/10 px-4 py-3 text-sm text-emerald-900">
                {{ session('status') }}
            </div>
        @endif

        @if ($section === 'pedidos')
            <section class="flex flex-col gap-4">
                <div>
                    <h1 class="font-display text-2xl font-bold sm:text-3xl">Meus pedidos</h1>
                    <p class="pt-1 text-sm text-ink/60">Acompanhe o status de revisão e produção dos seus pedidos.</p>
                </div>

                @forelse ($orders as $order)
                    <a
                        href="{{ route('orders.show', $order) }}"
                        class="flex flex-col gap-3 rounded-lg border border-ink/10 bg-white/90 p-5 transition-colors hover:border-ink sm:flex-row sm:items-center sm:justify-between"
                    >
                        <div class="flex min-w-0 flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs text-ink/70">#{{ $order->number }}</span>
                                <span @class(['rounded-sm px-2 py-1 text-[0.65rem] font-semibold uppercase tracking-wide', $order->status->badgeClasses()])>
                                    {{ $order->status->label() }}
                                </span>
                            </div>
                            <p class="text-sm text-ink">
                                {{ $order->items->map(fn ($item) => $item->quantity.'x '.$item->product_name)->join(', ') ?: 'Pedido MarkPrint' }}
                            </p>
                            <span class="text-xs text-ink/55">Realizado em {{ $order->created_at->format('d/m/Y') }}</span>
                        </div>
                        <span class="font-display text-lg font-bold tabular-nums sm:text-xl">{{ $order->formattedTotal() }}</span>
                    </a>
                @empty
                    <div class="flex flex-col items-center gap-4 rounded-lg border border-ink/10 bg-white/90 px-6 py-12 text-center">
                        <span class="material-symbols-outlined text-[40px] text-ink/40" aria-hidden="true">shopping_bag</span>
                        <div class="flex max-w-md flex-col gap-1">
                            <h2 class="font-display text-xl font-bold">Você ainda não tem pedidos</h2>
                            <p class="text-sm text-ink/60">Explore o catálogo de canecas, caixas, sacolas, chaveiros e topos personalizáveis.</p>
                        </div>
                        <a href="{{ route('catalog') }}" class="mp-btn-primary">Continuar comprando</a>
                    </div>
                @endforelse
            </section>
        @endif

        @if ($section === 'artes')
            <section class="flex flex-col gap-4">
                <div>
                    <h1 class="font-display text-2xl font-bold sm:text-3xl">Pedidos de arte</h1>
                    <p class="pt-1 text-sm text-ink/60">Status das suas solicitações de arte sob encomenda.</p>
                </div>

                @forelse ($artRequests as $artRequest)
                    <article class="flex flex-col gap-3 rounded-lg border border-ink/10 bg-white/90 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 flex-col gap-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="text-base font-semibold">{{ $artRequest->title }}</span>
                                <span @class(['rounded-sm px-2 py-1 text-[0.65rem] font-semibold uppercase tracking-wide', $artRequest->status->badgeClasses()])>
                                    {{ $artRequest->status->label() }}
                                </span>
                            </div>
                            <span class="text-sm text-ink/55">
                                Enviado em {{ $artRequest->created_at->format('d/m/Y') }}
                                @if ($artRequest->formattedQuote())
                                    · Orçamento: {{ $artRequest->formattedQuote() }}
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('art-requests.create') }}" class="mp-btn-ghost text-sm">Nova solicitação</a>
                    </article>
                @empty
                    <div class="flex flex-col items-center gap-4 rounded-lg border border-ink/10 bg-white/90 px-6 py-12 text-center">
                        <span class="material-symbols-outlined text-[40px] text-ink/40" aria-hidden="true">brush</span>
                        <div class="flex max-w-md flex-col gap-1">
                            <h2 class="font-display text-xl font-bold">Nenhuma arte sob encomenda</h2>
                            <p class="text-sm text-ink/60">Envie um briefing e receba orçamento da MarkPrint.</p>
                        </div>
                        <a href="{{ route('art-requests.create') }}" class="mp-btn-primary">Pedir arte</a>
                    </div>
                @endforelse
            </section>
        @endif

        @if ($section === 'dados')
            <section class="flex flex-col gap-4">
                <div>
                    <h1 class="font-display text-2xl font-bold sm:text-3xl">Meus dados</h1>
                    <p class="pt-1 text-sm text-ink/60">Mantenha nome, e-mail e WhatsApp atualizados para receber prévias de arte.</p>
                </div>

                <form method="POST" action="{{ route('account.profile') }}" class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-6">
                    @csrf
                    @method('PATCH')

                    <div class="flex flex-col gap-1.5">
                        <label for="name" class="mp-label mb-0">Nome completo</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" class="mp-input min-h-11">
                        <x-input-error :messages="$errors->get('name')" class="mt-1" />
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="flex flex-col gap-1.5">
                            <label for="email" class="mp-label mb-0">E-mail</label>
                            <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required autocomplete="username" class="mp-input min-h-11">
                            <x-input-error :messages="$errors->get('email')" class="mt-1" />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="phone" class="mp-label mb-0">Telefone / WhatsApp</label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" required autocomplete="tel" placeholder="(11) 98765-4321" class="mp-input min-h-11">
                            <x-input-error :messages="$errors->get('phone')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="mp-btn-primary">Salvar dados</button>
                    </div>
                </form>
            </section>
        @endif

        @if ($section === 'endereco')
            <section class="flex flex-col gap-4">
                <div>
                    <h1 class="font-display text-2xl font-bold sm:text-3xl">Endereço de entrega</h1>
                    <p class="pt-1 text-sm text-ink/60">Endereço padrão para frete e entregas (usado quando o frete real entrar).</p>
                </div>

                <form method="POST" action="{{ route('account.address') }}" class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-6">
                    @csrf
                    @method('PATCH')

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="shipping_postal_code" class="mp-label mb-0">CEP</label>
                            <input id="shipping_postal_code" type="text" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->shipping_postal_code) }}" required class="mp-input min-h-11" placeholder="01310-100">
                            <x-input-error :messages="$errors->get('shipping_postal_code')" class="mt-1" />
                        </div>
                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label for="shipping_street" class="mp-label mb-0">Rua</label>
                            <input id="shipping_street" type="text" name="shipping_street" value="{{ old('shipping_street', $user->shipping_street) }}" required class="mp-input min-h-11" placeholder="Av. Paulista">
                            <x-input-error :messages="$errors->get('shipping_street')" class="mt-1" />
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="flex flex-col gap-1.5">
                            <label for="shipping_number" class="mp-label mb-0">Número</label>
                            <input id="shipping_number" type="text" name="shipping_number" value="{{ old('shipping_number', $user->shipping_number) }}" class="mp-input min-h-11" placeholder="1000">
                        </div>
                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label for="shipping_complement" class="mp-label mb-0">Complemento</label>
                            <input id="shipping_complement" type="text" name="shipping_complement" value="{{ old('shipping_complement', $user->shipping_complement) }}" class="mp-input min-h-11" placeholder="Sala 12">
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="flex flex-col gap-1.5 sm:col-span-2">
                            <label for="shipping_city" class="mp-label mb-0">Cidade</label>
                            <input id="shipping_city" type="text" name="shipping_city" value="{{ old('shipping_city', $user->shipping_city) }}" required class="mp-input min-h-11" placeholder="São Paulo">
                            <x-input-error :messages="$errors->get('shipping_city')" class="mt-1" />
                        </div>
                        <div class="flex flex-col gap-1.5">
                            <label for="shipping_state" class="mp-label mb-0">UF</label>
                            <input id="shipping_state" type="text" name="shipping_state" value="{{ old('shipping_state', $user->shipping_state) }}" required maxlength="2" class="mp-input min-h-11 uppercase" placeholder="SP">
                            <x-input-error :messages="$errors->get('shipping_state')" class="mt-1" />
                        </div>
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="shipping_district" class="mp-label mb-0">Bairro</label>
                        <input id="shipping_district" type="text" name="shipping_district" value="{{ old('shipping_district', $user->shipping_district) }}" class="mp-input min-h-11" placeholder="Bela Vista">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="mp-btn-primary">Salvar endereço</button>
                    </div>
                </form>
            </section>
        @endif

        @if ($section === 'senha')
            <section class="flex flex-col gap-4">
                <div>
                    <h1 class="font-display text-2xl font-bold sm:text-3xl">Alterar senha</h1>
                    <p class="pt-1 text-sm text-ink/60">Atualize sua senha de acesso para manter a conta protegida.</p>
                </div>

                <form method="POST" action="{{ route('account.password') }}" class="flex max-w-lg flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-6">
                    @csrf
                    @method('PUT')

                    <div class="flex flex-col gap-1.5">
                        <label for="current_password" class="mp-label mb-0">Senha atual</label>
                        <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="mp-input min-h-11" placeholder="••••••••">
                        <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password" class="mp-label mb-0">Nova senha</label>
                        <input id="password" type="password" name="password" required autocomplete="new-password" class="mp-input min-h-11" placeholder="Mínimo 8 caracteres">
                        <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
                    </div>

                    <div class="flex flex-col gap-1.5">
                        <label for="password_confirmation" class="mp-label mb-0">Confirmar nova senha</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="mp-input min-h-11" placeholder="Repita a nova senha">
                    </div>

                    <div class="flex justify-end pt-2">
                        <button type="submit" class="mp-btn-primary">Atualizar senha</button>
                    </div>
                </form>
            </section>
        @endif
    </div>
</div>
@endsection
