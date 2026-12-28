<?php

namespace Tests\Feature;

use App\Enums\QuoteStatus;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use App\Services\PosSaleService;
use App\Services\QuoteService;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use InvalidArgumentException;
use Tests\TestCase;

class PosSaleServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_converting_quote_creates_paid_order_and_decrements_stock(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'chaveiro-acrilico-personalizado')->firstOrFail();
        $stockBefore = $product->stock;

        $customer = [
            'type' => 'company',
            'name' => 'Marina Souza',
            'email' => 'compras@acme.example',
            'phone' => '(11) 97777-1234',
            'company_name' => 'Acme Comunicação Visual LTDA',
            'trade_name' => 'Acme Brindes',
            'document' => '04252011000110',
        ];

        $items = [[
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => 5,
            'unit_price_cents' => $product->price_cents,
            'total_cents' => $product->price_cents * 5,
            'personalization' => null,
            'artwork_path' => null,
            'custom_text' => 'Time comercial',
        ]];

        $quote = app(QuoteService::class)->save(null, $customer, $items, 'Pedido corporativo', $admin);

        $this->assertSame($stockBefore, $product->fresh()->stock);

        $order = app(PosSaleService::class)->sell(
            $customer,
            $items,
            ['payment_method' => 'cash', 'fulfillment' => 'pickup'],
            $admin,
            $quote,
        );

        $this->assertSame(QuoteStatus::Converted, $quote->fresh()->status);
        $this->assertSame($order->id, $quote->fresh()->converted_order_id);
        $this->assertTrue($order->isPaid());
        $this->assertSame($stockBefore - 5, $product->fresh()->stock);
        $this->assertSame(5, $order->items()->sum('quantity'));
    }

    public function test_sale_rejects_quantity_above_stock(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'topo-de-bolo-acrilico')->firstOrFail();

        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Estoque insuficiente');

        app(PosSaleService::class)->sell(
            [
                'type' => 'person',
                'name' => 'Cliente balcão',
                'phone' => '11988887777',
            ],
            [[
                'product_id' => $product->id,
                'product_name' => $product->name,
                'sku' => $product->sku,
                'quantity' => $product->stock + 1,
                'unit_price_cents' => $product->price_cents,
                'total_cents' => $product->price_cents * ($product->stock + 1),
            ]],
            ['payment_method' => 'card', 'fulfillment' => 'pickup'],
            $admin,
        );
    }

    public function test_converted_quote_cannot_be_edited(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $quote = Quote::factory()->create([
            'status' => QuoteStatus::Converted,
            'user_id' => $admin->id,
        ]);

        $this->expectException(InvalidArgumentException::class);

        app(QuoteService::class)->save(
            $quote,
            [
                'type' => 'person',
                'name' => 'Cliente',
            ],
            [[
                'product_name' => 'Item',
                'quantity' => 1,
                'unit_price_cents' => 1000,
                'total_cents' => 1000,
            ]],
            null,
            $admin,
        );
    }
}
