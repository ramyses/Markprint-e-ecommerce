<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccountPageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_account_page(): void
    {
        $this->get(route('account'))
            ->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_view_account_hub(): void
    {
        $user = User::factory()->create([
            'name' => 'Mariana Almeida',
            'phone' => '(11) 98765-4321',
        ]);

        $this->actingAs($user)
            ->get(route('account'))
            ->assertOk()
            ->assertSee('Meus pedidos')
            ->assertSee('Pedidos de arte')
            ->assertSee('Meus dados')
            ->assertSee('Endereço de entrega')
            ->assertSee('Alterar senha')
            ->assertSee('Sair da conta')
            ->assertSee('Mariana Almeida');
    }

    public function test_user_can_update_profile_from_account(): void
    {
        $user = User::factory()->create([
            'phone' => '(11) 90000-0000',
        ]);

        $this->actingAs($user)
            ->patch(route('account.profile'), [
                'name' => 'Nome Atualizado',
                'email' => $user->email,
                'phone' => '(11) 91111-1111',
            ])
            ->assertRedirect(route('account', ['secao' => 'dados']));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'Nome Atualizado',
            'phone' => '(11) 91111-1111',
        ]);
    }

    public function test_user_can_save_shipping_address(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->patch(route('account.address'), [
                'shipping_postal_code' => '01310-100',
                'shipping_street' => 'Av. Paulista',
                'shipping_number' => '1000',
                'shipping_city' => 'São Paulo',
                'shipping_state' => 'sp',
                'shipping_district' => 'Bela Vista',
            ])
            ->assertRedirect(route('account', ['secao' => 'endereco']));

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'shipping_street' => 'Av. Paulista',
            'shipping_state' => 'SP',
            'shipping_city' => 'São Paulo',
        ]);
    }
}
