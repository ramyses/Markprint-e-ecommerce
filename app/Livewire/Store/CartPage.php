<?php

namespace App\Livewire\Store;

use App\Models\CartItem;
use App\Services\CartService;
use Livewire\Component;

class CartPage extends Component
{
    public function updateQuantity(int $itemId, int $quantity, CartService $cartService): void
    {
        $item = $this->findOwnedItem($itemId, $cartService);
        $cartService->updateQuantity($item, $quantity);
    }

    public function removeItem(int $itemId, CartService $cartService): void
    {
        $item = $this->findOwnedItem($itemId, $cartService);
        $cartService->remove($item);
    }

    protected function findOwnedItem(int $itemId, CartService $cartService): CartItem
    {
        $cart = $cartService->current();

        return $cart->items()->whereKey($itemId)->firstOrFail();
    }

    public function render(CartService $cartService)
    {
        $cart = $cartService->current()->load('items.product.category');

        return view('livewire.store.cart-page', [
            'cart' => $cart,
            'subtotal' => $cart->subtotalCents(),
        ])->layout('layouts.store')->title('Carrinho — MarkPrint Design');
    }
}
