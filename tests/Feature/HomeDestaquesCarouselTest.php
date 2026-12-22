<?php

namespace Tests\Feature;

use App\Models\Product;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomeDestaquesCarouselTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_destaques_carousel_lists_up_to_ten_products(): void
    {
        $products = Product::factory()->count(12)->create([
            'is_active' => true,
            'is_featured' => true,
        ]);

        $response = $this->get(route('home'));

        $response
            ->assertOk()
            ->assertSee('Destaques', false)
            ->assertSee('aria-label="Produtos em destaque"', false);

        $shown = $products->take(10);
        $hidden = $products->skip(10);

        foreach ($shown as $product) {
            $response->assertSee($product->name, false);
        }

        foreach ($hidden as $product) {
            $response->assertDontSee($product->name, false);
        }
    }

    public function test_home_destaques_fills_with_active_products_when_featured_are_few(): void
    {
        $featured = Product::factory()->count(3)->create([
            'is_active' => true,
            'is_featured' => true,
        ]);

        $fillers = Product::factory()->count(8)->create([
            'is_active' => true,
            'is_featured' => false,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();

        foreach ($featured as $product) {
            $response->assertSee($product->name, false);
        }

        foreach ($fillers->take(7) as $product) {
            $response->assertSee($product->name, false);
        }

        $response->assertDontSee($fillers->last()->name, false);
    }
}
