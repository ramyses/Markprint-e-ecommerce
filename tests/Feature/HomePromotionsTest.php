<?php

namespace Tests\Feature;

use App\Models\Product;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePromotionsTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_lists_products_on_promotion(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $this->assertTrue(
            Product::query()->onPromotion()->exists(),
            'Seeder should create at least one product on promotion.',
        );

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Produtos em promoção', false)
            ->assertSee('Promoção', false)
            ->assertSee('Caneca Cerâmica Branca 325ml', false);
    }

    public function test_home_hides_promotions_section_when_empty(): void
    {
        $this->seed(MarkPrintSeeder::class);

        Product::query()->update(['compare_at_cents' => null]);

        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee('Produtos em promoção', false);
    }
}
