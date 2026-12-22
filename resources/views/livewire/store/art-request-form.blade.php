<div>
    <section
        class="border-b border-white/10 bg-ink text-paper"
        style="background-image: radial-gradient(circle at 12% 25%, rgba(42, 212, 255, 0.14), transparent 40%), radial-gradient(circle at 85% 75%, rgba(255, 45, 155, 0.14), transparent 42%);"
    >
        <div class="mp-container flex flex-col gap-4 py-12 sm:py-16">
            <span class="text-xs font-semibold uppercase tracking-[0.22em] text-mark-yellow">Arte sob encomenda</span>
            <h1 class="max-w-3xl font-sans text-3xl font-bold leading-snug tracking-tight text-balance sm:text-4xl lg:text-5xl lg:leading-tight">
                Criamos a arte do seu projeto do zero.
            </h1>
            <p class="max-w-prose text-sm text-pretty text-paper/70 sm:text-base">
                Conte o que você precisa no briefing abaixo. Nossa equipe analisa suas referências e envia o orçamento para aprovação direto na sua conta.
            </p>
        </div>
    </section>

    <section class="mp-container grid items-start gap-8 py-10 sm:py-12 lg:grid-cols-12 lg:gap-12">
        <form wire:submit="submit" class="flex flex-col gap-6 rounded-lg border border-ink/10 bg-white/90 p-5 sm:p-8 lg:col-span-8">
            <div class="grid gap-4 sm:grid-cols-2">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink">Nome</span>
                    <input type="text" wire:model="customer_name" class="mp-input min-h-11">
                    @error('customer_name') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink">Telefone</span>
                    <input type="tel" wire:model="customer_phone" placeholder="(11) 98765-4321" class="mp-input min-h-11">
                </label>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink">E-mail</span>
                    <input type="email" wire:model="customer_email" class="mp-input min-h-11">
                    @error('customer_email') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>
                <label class="flex flex-col gap-1">
                    <span class="text-xs font-semibold uppercase tracking-wide text-ink">Título do projeto</span>
                    <input type="text" wire:model="title" placeholder="Ex.: Kit boas-vindas equipe 2026" class="mp-input min-h-11">
                    @error('title') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
                </label>
            </div>

            <label class="flex flex-col gap-1">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Briefing</span>
                <textarea
                    wire:model="briefing"
                    rows="6"
                    placeholder="Descreva cores, estilo, textos obrigatórios, formatos desejados e prazo..."
                    class="mp-input"
                ></textarea>
                @error('briefing') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </label>

            <div class="flex flex-col gap-2">
                <span class="text-xs font-semibold uppercase tracking-wide text-ink">Upload de referência</span>
                <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                    <label class="inline-flex min-h-11 cursor-pointer items-center justify-center gap-2 rounded-md bg-ink px-5 py-2.5 text-sm font-semibold text-paper transition-colors hover:bg-ink-soft">
                        <span class="material-symbols-outlined text-[20px] text-mark-yellow" aria-hidden="true">upload_file</span>
                        <span wire:loading.remove wire:target="reference">
                            {{ $reference ? $reference->getClientOriginalName() : 'Selecionar arquivo' }}
                        </span>
                        <span wire:loading wire:target="reference">Enviando...</span>
                        <input type="file" wire:model="reference" class="sr-only" accept=".png,.jpg,.jpeg,.pdf,.svg,.zip">
                    </label>
                    <span class="text-xs text-ink/55 sm:text-sm">Opcional: logo, paleta ou imagem de inspiração.</span>
                </div>
                @error('reference') <p class="text-sm text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="flex flex-col gap-3 border-t border-ink/10 pt-4 sm:flex-row sm:items-center sm:justify-between">
                <span class="text-xs text-ink/55 sm:text-sm">Retorno com orçamento em até 1 dia útil.</span>
                <button type="submit" class="mp-btn-primary justify-center sm:min-w-44">Enviar briefing</button>
            </div>
        </form>

        <aside class="flex flex-col gap-4 rounded-lg border border-ink/10 bg-white/90 p-5 lg:col-span-4">
            <h2 class="font-display text-xl font-bold">Como funciona</h2>
            <div class="flex flex-col gap-4">
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-ink" aria-hidden="true">edit_note</span>
                    <p class="text-sm text-ink/60">Você descreve a ideia e anexa referências visuais.</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-ink" aria-hidden="true">request_quote</span>
                    <p class="text-sm text-ink/60">Nossa equipe orça o projeto e envia para sua aprovação.</p>
                </div>
                <div class="flex items-start gap-3">
                    <span class="material-symbols-outlined shrink-0 text-[20px] text-ink" aria-hidden="true">verified</span>
                    <p class="text-sm text-ink/60">Após aprovado, a arte pode ser convertida direto em pedido.</p>
                </div>
            </div>
        </aside>
    </section>
</div>
