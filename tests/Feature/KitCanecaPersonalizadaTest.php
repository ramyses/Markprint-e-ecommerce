<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Support\ProductVisual;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KitCanecaPersonalizadaTest extends TestCase
{
    use RefreshDatabase;

    public function test_kit_caneca_is_listed_and_priced_correctly(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $product = Product::query()->where('slug', 'kit-caneca-personalizada')->first();

        $this->assertNotNull($product);
        $this->assertSame(5800, $product->price_cents);
        $this->assertSame('R$ 58,00', $product->formattedPrice());
        $this->assertNotEmpty(ProductVisual::galleryUrls($product));

        $this->get(route('catalog', ['categoria' => 'canecas']))
            ->assertOk()
            ->assertSee('Kit caneca personalizada');

        $this->get(route('products.show', 'kit-caneca-personalizada'))
            ->assertOk()
            ->assertSee('Kit caneca personalizada')
            ->assertSee('R$ 58,00')
            ->assertSee('SKU: KIT-CAN-01');
    }
}
