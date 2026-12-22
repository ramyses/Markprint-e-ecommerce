<?php

namespace Tests\Feature;

use App\Livewire\Store\ProductConfigurator;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class ProductConfiguratorAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MarkPrintSeeder::class);
    }

    public function test_guest_sees_login_gate_instead_of_configurator_fields(): void
    {
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Entre na sua conta para escolher o acabamento')
            ->assertSee('Entrar')
            ->assertDontSee('Selecionar arquivo');
    }

    public function test_guest_cannot_call_add_to_cart_via_livewire(): void
    {
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();

        Livewire::test(ProductConfigurator::class, ['product' => $product])
            ->call('addToCart')
            ->assertForbidden();
    }

    public function test_guest_cannot_update_configurator_state_via_livewire(): void
    {
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();

        Livewire::test(ProductConfigurator::class, ['product' => $product])
            ->set('quantity', 3)
            ->assertForbidden();
    }

    public function test_authenticated_user_sees_configurator_and_can_add_to_cart(): void
    {
        $user = User::query()->where('email', 'cliente@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();
        $optionValueId = $product->options()->firstOrFail()->values()->firstOrFail()->id;

        $this->actingAs($user)
            ->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Comprar')
            ->assertSee('Selecionar arquivo')
            ->assertDontSee('Entre na sua conta para escolher o acabamento');

        Livewire::actingAs($user)
            ->test(ProductConfigurator::class, ['product' => $product])
            ->set('selectedOptions.acabamento', $optionValueId)
            ->set('customText', 'MarkPrint')
            ->set('quantity', 2)
            ->call('addToCart')
            ->assertRedirect(route('cart'));

        $this->assertDatabaseHas('cart_items', [
            'product_id' => $product->id,
            'quantity' => 2,
            'custom_text' => 'MarkPrint',
        ]);
    }

    public function test_guest_is_redirected_from_cart_and_checkout(): void
    {
        $this->get(route('cart'))->assertRedirect(route('login'));
        $this->get(route('checkout'))->assertRedirect(route('login'));
        $this->get(route('art-requests.create'))->assertRedirect(route('login'));
    }
}
