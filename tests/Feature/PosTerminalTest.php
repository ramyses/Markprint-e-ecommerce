<?php

namespace Tests\Feature;

use App\Enums\OrderSource;
use App\Enums\QuoteStatus;
use App\Livewire\Pos\Terminal;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PosTerminalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(MarkPrintSeeder::class);
    }

    public function test_guest_is_redirected_from_pdv_to_login(): void
    {
        $this->get(route('pos.terminal'))
            ->assertRedirect(route('login'));
    }

    public function test_customer_cannot_open_pdv(): void
    {
        $customer = User::query()->where('email', 'cliente@markprint.local')->firstOrFail();

        $this->actingAs($customer)
            ->get(route('pos.terminal'))
            ->assertForbidden();
    }

    public function test_admin_can_open_pdv_terminal(): void
    {
        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('pos.terminal'))
            ->assertOk()
            ->assertSee('Caixa')
            ->assertSee('Salvar orçamento')
            ->assertSee('Cobrar e fechar venda');
    }

    public function test_admin_can_save_company_quote_without_decreasing_stock(): void
    {
        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();
        $stockBefore = $product->stock;

        $this->actingAs($admin);

        Livewire::test(Terminal::class)
            ->call('selectProduct', $product->id)
            ->set('quantity', 10)
            ->set('customText', 'Logo Acme')
            ->call('addItem')
            ->set('customerType', 'company')
            ->set('companyName', 'Acme Comunicação Visual LTDA')
            ->set('tradeName', 'Acme Brindes')
            ->set('document', '04.252.011/0001-10')
            ->set('customerName', 'Marina Souza')
            ->set('customerPhone', '(11) 97777-1234')
            ->call('saveQuote')
            ->assertHasNoErrors()
            ->assertSee('Orçamento');

        $quote = Quote::query()->latest('id')->firstOrFail();

        $this->assertSame(QuoteStatus::Draft, $quote->status);
        $this->assertSame(10, $quote->items()->sum('quantity'));
        $this->assertSame('04252011000110', $quote->document);
        $this->assertSame($stockBefore, $product->fresh()->stock);
        $this->assertDatabaseHas('customers', [
            'document' => '04252011000110',
            'trade_name' => 'Acme Brindes',
        ]);
    }

    public function test_admin_can_close_paid_pickup_sale_and_open_receipt(): void
    {
        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();
        $stockBefore = $product->stock;

        $this->actingAs($admin);

        Livewire::test(Terminal::class)
            ->call('selectProduct', $product->id)
            ->set('quantity', 2)
            ->call('addItem')
            ->set('customerType', 'company')
            ->set('companyName', 'Acme Comunicação Visual LTDA')
            ->set('document', '04252011000110')
            ->set('customerName', 'Marina Souza')
            ->set('paymentMethod', 'pix')
            ->set('fulfillment', 'pickup')
            ->call('completeSale')
            ->assertHasNoErrors();

        $order = Order::query()->latest('id')->firstOrFail();

        $this->assertSame(OrderSource::Pdv, $order->source);
        $this->assertTrue($order->isPickup());
        $this->assertTrue($order->isPaid());
        $this->assertSame($stockBefore - 2, $product->fresh()->stock);

        $this->get(route('pos.orders.receipt', $order))
            ->assertOk()
            ->assertSee($order->number)
            ->assertSee('Comprovante de venda')
            ->assertSee('Acme Brindes');
    }

    public function test_company_sale_requires_valid_cnpj(): void
    {
        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $product = Product::query()->where('slug', 'caneca-ceramica-branca-325ml')->firstOrFail();

        $this->actingAs($admin);

        Livewire::test(Terminal::class)
            ->call('selectProduct', $product->id)
            ->call('addItem')
            ->set('customerType', 'company')
            ->set('companyName', 'Empresa Sem CNPJ')
            ->set('document', '11.111.111/1111-11')
            ->set('customerName', 'Contato')
            ->call('completeSale')
            ->assertHasErrors(['document']);
    }
}
