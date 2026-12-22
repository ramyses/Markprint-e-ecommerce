<?php

namespace Tests\Feature;

use App\Enums\OrderStatus;
use App\Models\Product;
use App\Models\User;
use App\Services\CartService;
use App\Services\OrderService;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CheckoutFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_simulated_checkout_creates_pending_review_order(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $user = User::query()->where('email', 'cliente@markprint.local')->firstOrFail();
        $this->actingAs($user);

        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();
        $optionValueId = $product->options()->firstOrFail()->values()->firstOrFail()->id;

        $cart = app(CartService::class);
        $cart->add($product, 2, [
            'acabamento' => $optionValueId,
        ], 'Feliz aniversário');

        $order = app(OrderService::class)->checkoutFromCart([
            'customer_name' => 'Lukas',
            'customer_email' => 'lukas@example.com',
            'customer_phone' => '11999999999',
            'shipping_street' => 'Rua das Artes',
            'shipping_number' => '100',
            'shipping_district' => 'Centro',
            'shipping_city' => 'São Paulo',
            'shipping_state' => 'SP',
            'shipping_postal_code' => '01000-000',
            'customer_notes' => 'Teste MVP',
        ], $user);

        $this->assertSame(OrderStatus::PendingReview, $order->status);
        $this->assertSame(2, $order->items()->sum('quantity'));
        $this->assertGreaterThan(0, $order->total_cents);
        $this->assertDatabaseHas('order_status_histories', [
            'order_id' => $order->id,
            'to_status' => OrderStatus::PendingReview->value,
        ]);
    }
}
