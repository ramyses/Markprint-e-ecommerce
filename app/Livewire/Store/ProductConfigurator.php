<?php

namespace App\Livewire\Store;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ProductConfigurator extends Component
{
    use WithFileUploads;

    public Product $product;

    public array $selectedOptions = [];

    public string $customText = '';

    public int $quantity = 1;

    public $artwork;

    public function mount(Product $product): void
    {
        $this->product = $product->load(['options.values', 'images', 'category']);

        if (! auth()->check()) {
            return;
        }

        foreach ($this->product->options as $option) {
            if ($option->type === 'select' && $option->values->isNotEmpty()) {
                $this->selectedOptions[$option->slug] = $option->values->first()->id;
            }
        }
    }

    public function updated($property): void
    {
        $this->ensureAuthenticated();
    }

    public function addToCart(CartService $cartService): void
    {
        $this->ensureAuthenticated();

        $this->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:50'],
            'customText' => [$this->product->allows_custom_text ? 'nullable' : 'prohibited', 'string', 'max:500'],
            'artwork' => [
                $this->product->allows_artwork_upload ? 'nullable' : 'prohibited',
                'file',
                'mimes:png,jpg,jpeg,pdf',
                'max:10240',
            ],
        ]);

        foreach ($this->product->options->where('is_required', true) as $option) {
            if ($option->type === 'select' && empty($this->selectedOptions[$option->slug])) {
                $this->addError('selectedOptions.'.$option->slug, 'Selecione '.$option->name.'.');

                return;
            }
        }

        $cartService->add(
            $this->product,
            $this->quantity,
            $this->selectedOptions,
            $this->customText ?: null,
            $this->artwork,
        );

        $this->artwork = null;
        $this->dispatch('cart-updated');
        session()->flash('status', 'Produto adicionado ao carrinho.');

        $this->redirect(route('cart'), navigate: true);
    }

    protected function ensureAuthenticated(): void
    {
        if (! auth()->check()) {
            abort(403, 'Faça login para personalizar e comprar.');
        }
    }

    public function render()
    {
        return view('livewire.store.product-configurator');
    }
}
