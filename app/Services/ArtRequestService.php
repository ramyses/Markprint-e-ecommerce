<?php

namespace App\Services;

use App\Enums\ArtRequestStatus;
use App\Enums\OrderStatus;
use App\Models\ArtRequest;
use App\Models\Order;
use App\Models\OrderStatusHistory;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class ArtRequestService
{
    public function markQuoted(ArtRequest $request, int $quotedPriceCents, ?User $actor = null, ?string $note = null): ArtRequest
    {
        if ($quotedPriceCents < 0) {
            throw new InvalidArgumentException('Orçamento inválido.');
        }

        $request->update([
            'status' => ArtRequestStatus::Quoted,
            'quoted_price_cents' => $quotedPriceCents,
            'admin_notes' => $note ?? $request->admin_notes,
        ]);

        return $request->fresh();
    }

    public function approve(ArtRequest $request, ?User $actor = null): ArtRequest
    {
        if ($request->quoted_price_cents === null) {
            throw new InvalidArgumentException('Defina o orçamento antes de aprovar.');
        }

        $request->update(['status' => ArtRequestStatus::Approved]);

        return $request->fresh();
    }

    public function reject(ArtRequest $request, ?string $note = null): ArtRequest
    {
        $request->update([
            'status' => ArtRequestStatus::Rejected,
            'admin_notes' => $note ?? $request->admin_notes,
        ]);

        return $request->fresh();
    }

    public function convertToOrder(ArtRequest $request, ?User $actor = null): Order
    {
        if (! in_array($request->status, [ArtRequestStatus::Quoted, ArtRequestStatus::Approved], true)) {
            throw new InvalidArgumentException('Só é possível converter solicitações orçadas ou aprovadas.');
        }

        if ($request->quoted_price_cents === null) {
            throw new InvalidArgumentException('Orçamento obrigatório para converter em pedido.');
        }

        if ($request->converted_order_id) {
            return Order::query()->findOrFail($request->converted_order_id);
        }

        return DB::transaction(function () use ($request, $actor) {
            $order = Order::query()->create([
                'number' => $this->generateNumber(),
                'user_id' => $request->user_id,
                'status' => OrderStatus::PendingReview,
                'customer_name' => $request->customer_name,
                'customer_email' => $request->customer_email,
                'customer_phone' => $request->customer_phone,
                'shipping_street' => 'A definir',
                'shipping_city' => 'A definir',
                'shipping_state' => 'SP',
                'shipping_postal_code' => '00000-000',
                'subtotal_cents' => $request->quoted_price_cents,
                'shipping_cents' => 0,
                'total_cents' => $request->quoted_price_cents,
                'customer_notes' => $request->briefing,
                'admin_notes' => 'Convertido da solicitação de arte #'.$request->id,
            ]);

            $order->items()->create([
                'product_id' => null,
                'product_name' => 'Arte sob encomenda: '.$request->title,
                'sku' => 'ART-'.$request->id,
                'quantity' => 1,
                'unit_price_cents' => $request->quoted_price_cents,
                'total_cents' => $request->quoted_price_cents,
                'personalization' => [
                    'art_request_id' => $request->id,
                    'title' => $request->title,
                ],
                'artwork_path' => $request->reference_path,
                'custom_text' => $request->briefing,
            ]);

            OrderStatusHistory::query()->create([
                'order_id' => $order->id,
                'from_status' => null,
                'to_status' => OrderStatus::PendingReview->value,
                'user_id' => $actor?->id,
                'note' => 'Pedido criado a partir de arte sob encomenda #'.$request->id,
            ]);

            $request->update([
                'status' => ArtRequestStatus::Converted,
                'converted_order_id' => $order->id,
            ]);

            return $order->load('items');
        });
    }

    protected function generateNumber(): string
    {
        do {
            $number = 'MP-ART-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
