<?php

namespace Tests\Feature;

use App\Enums\ArtRequestStatus;
use App\Enums\OrderStatus;
use App\Models\ArtRequest;
use App\Models\User;
use App\Services\ArtRequestService;
use Database\Seeders\MarkPrintSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ArtRequestFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_submit_art_request(): void
    {
        $this->seed(MarkPrintSeeder::class);
        $user = User::query()->where('email', 'cliente@markprint.local')->firstOrFail();

        $this->actingAs($user)
            ->get(route('art-requests.create'))
            ->assertOk();

        $request = ArtRequest::query()->create([
            'user_id' => $user->id,
            'status' => ArtRequestStatus::New,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'title' => 'Logo para topo',
            'briefing' => 'Preciso de uma arte com nome Maria e tema floral.',
        ]);

        $this->assertDatabaseHas('art_requests', [
            'id' => $request->id,
            'status' => ArtRequestStatus::New->value,
        ]);
    }

    public function test_admin_can_quote_and_convert_art_request_to_order(): void
    {
        $this->seed(MarkPrintSeeder::class);

        $admin = User::query()->where('email', 'admin@markprint.local')->firstOrFail();
        $customer = User::query()->where('email', 'cliente@markprint.local')->firstOrFail();

        $request = ArtRequest::query()->create([
            'user_id' => $customer->id,
            'status' => ArtRequestStatus::New,
            'customer_name' => $customer->name,
            'customer_email' => $customer->email,
            'title' => 'Arte corporativa',
            'briefing' => 'Logo vetorial para caneca e sacola.',
        ]);

        $service = app(ArtRequestService::class);
        $service->markQuoted($request, 12900, $admin, 'Prazo 5 dias');
        $service->approve($request->fresh(), $admin);
        $order = $service->convertToOrder($request->fresh(), $admin);

        $this->assertSame(OrderStatus::PendingReview, $order->status);
        $this->assertSame(12900, $order->total_cents);
        $this->assertDatabaseHas('art_requests', [
            'id' => $request->id,
            'status' => ArtRequestStatus::Converted->value,
            'converted_order_id' => $order->id,
        ]);
        $this->assertDatabaseHas('order_items', [
            'order_id' => $order->id,
            'product_name' => 'Arte sob encomenda: Arte corporativa',
        ]);
    }
}
