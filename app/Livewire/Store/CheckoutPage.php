<?php

namespace App\Livewire\Store;

use App\Services\CartService;
use App\Services\OrderService;
use Livewire\Component;

class CheckoutPage extends Component
{
    public string $customer_name = '';

    public string $customer_email = '';

    public string $customer_phone = '';

    public string $shipping_street = '';

    public string $shipping_number = '';

    public string $shipping_complement = '';

    public string $shipping_district = '';

    public string $shipping_city = '';

    public string $shipping_state = '';

    public string $shipping_postal_code = '';

    public string $customer_notes = '';

    public function mount(): void
    {
        if ($user = auth()->user()) {
            $this->customer_name = $user->name;
            $this->customer_email = $user->email;
            $this->customer_phone = $user->phone ?? '';
        }
    }

    public function placeOrder(OrderService $orderService, CartService $cartService): void
    {
        if ($cartService->current()->items()->count() === 0) {
            $this->addError('cart', 'Seu carrinho está vazio.');

            return;
        }

        $data = $this->validate([
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['required', 'email', 'max:255'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'shipping_street' => ['required', 'string', 'max:255'],
            'shipping_number' => ['nullable', 'string', 'max:50'],
            'shipping_complement' => ['nullable', 'string', 'max:255'],
            'shipping_district' => ['nullable', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:255'],
            'shipping_state' => ['required', 'string', 'size:2'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'customer_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $order = $orderService->checkoutFromCart($data, auth()->user());

        session([
            'recent_order_id' => $order->id,
            'status' => 'Pedido '.$order->number.' criado! Status: aguardando revisão (pagamento entra na Fase 2).',
        ]);

        $this->redirect(route('orders.show', $order), navigate: true);
    }

    public function render(CartService $cartService)
    {
        $cart = $cartService->current()->load('items.product.category');

        return view('livewire.store.checkout-page', [
            'cart' => $cart,
            'subtotal' => $cart->subtotalCents(),
        ])->layout('layouts.store')->title('Checkout simulado — MarkPrint Design');
    }
}
