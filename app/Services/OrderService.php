<?php

namespace App\Services;

use App\Enums\FulfillmentType;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class OrderService
{
    public function __construct(private readonly CartService $cartService) {}

    public function checkoutFromCart(array $data, ?User $user = null): Order
    {
        $cart = $this->cartService->current($user)->load('items.product');

        if ($cart->items->isEmpty()) {
            throw new InvalidArgumentException('Carrinho vazio.');
        }

        return DB::transaction(function () use ($cart, $data, $user) {
            $subtotal = $cart->subtotalCents();

            $order = Order::query()->create([
                'number' => $this->generateNumber(),
                'user_id' => $user?->id,
                'status' => OrderStatus::PendingReview,
                'source' => OrderSource::Online,
                'fulfillment' => FulfillmentType::Shipping,
                'customer_name' => $data['customer_name'],
                'customer_email' => $data['customer_email'],
                'customer_phone' => $data['customer_phone'] ?? null,
                'shipping_street' => $data['shipping_street'],
                'shipping_number' => $data['shipping_number'] ?? null,
                'shipping_complement' => $data['shipping_complement'] ?? null,
                'shipping_district' => $data['shipping_district'] ?? null,
                'shipping_city' => $data['shipping_city'],
                'shipping_state' => strtoupper($data['shipping_state']),
                'shipping_postal_code' => $data['shipping_postal_code'],
                'subtotal_cents' => $subtotal,
                'shipping_cents' => 0,
                'total_cents' => $subtotal,
                'customer_notes' => $data['customer_notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'sku' => $item->product->sku,
                    'quantity' => $item->quantity,
                    'unit_price_cents' => $item->unit_price_cents,
                    'total_cents' => $item->lineTotalCents(),
                    'personalization' => $item->personalization,
                    'artwork_path' => $item->artwork_path,
                    'custom_text' => $item->custom_text,
                ]);

                if ($item->product->track_stock) {
                    $item->product->decrement('stock', $item->quantity);
                }
            }

            $this->recordStatus($order, null, OrderStatus::PendingReview, $user, 'Pedido criado (checkout simulado).');

            foreach ($cart->items as $item) {
                $item->delete();
            }

            return $order->load('items');
        });
    }

    public function transition(Order $order, OrderStatus $to, ?User $actor = null, ?string $note = null): Order
    {
        $from = $order->status;

        if (! in_array($to, $from->allowedTransitions(), true)) {
            throw new InvalidArgumentException("Transição inválida de {$from->value} para {$to->value}.");
        }

        $order->update([
            'status' => $to,
            'reviewed_at' => $order->reviewed_at ?? now(),
        ]);

        $this->recordStatus($order, $from, $to, $actor, $note);

        return $order->fresh(['items', 'statusHistories']);
    }

    protected function recordStatus(
        Order $order,
        ?OrderStatus $from,
        OrderStatus $to,
        ?User $actor,
        ?string $note,
    ): void {
        OrderStatusHistory::query()->create([
            'order_id' => $order->id,
            'from_status' => $from?->value,
            'to_status' => $to->value,
            'user_id' => $actor?->id,
            'note' => $note,
        ]);
    }

    protected function generateNumber(): string
    {
        do {
            $number = 'MP-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
