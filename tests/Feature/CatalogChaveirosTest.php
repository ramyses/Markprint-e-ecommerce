<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogChaveirosTest extends TestCase
{
    use RefreshDatabase;

    public function test_catalog_lists_chaveiro_product(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $this->assertTrue(
            Product::query()->where('slug', 'chaveiro-acrilico-personalizado')->exists(),
        );

        $this->get(route('catalog', ['categoria' => 'chaveiros']))
            ->assertOk()
            ->assertSee('Chaveiro Acrílico Personalizado');

        $this->get(route('products.show', 'chaveiro-acrilico-personalizado'))
            ->assertOk()
            ->assertSee('Chaveiro Acrílico Personalizado')
            ->assertSee('SKU: CHV-ACR');
    }
}
