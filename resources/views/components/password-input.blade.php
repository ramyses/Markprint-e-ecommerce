@props([
    'id' => 'password',
    'name' => 'password',
    'autocomplete' => 'current-password',
    'placeholder' => '••••••••',
])

<div class="relative w-full" x-data="{ show: false }">
    <input
        id="{{ $id }}"
        name="{{ $name }}"
        x-bind:type="show ? 'text' : 'password'"
        required
        autocomplete="{{ $autocomplete }}"
        placeholder="{{ $placeholder }}"
        {{ $attributes->merge(['class' => 'mp-input min-h-11 w-full pr-12']) }}
    >
    <button
        type="button"
        class="absolute inset-y-0 right-0 z-10 flex w-11 items-center justify-center text-ink/45 hover:text-ink"
        x-on:click="show = ! show"
        x-bind:aria-label="show ? 'Ocultar senha' : 'Mostrar senha'"
    >
        <span class="material-symbols-outlined text-[20px]" x-show="! show" aria-hidden="true">visibility</span>
        <span class="material-symbols-outlined text-[20px]" x-show="show" x-cloak aria-hidden="true">visibility_off</span>
    </button>
</div>
