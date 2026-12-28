<?php

namespace App\Services;

use App\Enums\FulfillmentType;
use App\Enums\OrderSource;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\QuoteStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class PosSaleService
{
    public function __construct(
        private readonly CustomerDirectoryService $customers,
        private readonly QuoteService $quotes,
    ) {}

    /**
     * @param  array<string, mixed>  $customer
     * @param  list<array<string, mixed>>  $items
     * @param  array{payment_method: string, fulfillment?: string, notes?: string|null}  $sale
     */
    public function sell(array $customer, array $items, array $sale, User $cashier, ?Quote $quote = null): Order
    {
        if ($items === []) {
            throw new InvalidArgumentException('Inclua ao menos um item na venda.');
        }

        $payment = PaymentMethod::tryFrom($sale['payment_method'] ?? '');

        if (! $payment) {
            throw new InvalidArgumentException('Selecione a forma de pagamento.');
        }

        $fulfillment = FulfillmentType::tryFrom($sale['fulfillment'] ?? FulfillmentType::Pickup->value) ?? FulfillmentType::Pickup;

        if ($quote && $quote->status !== QuoteStatus::Draft) {
            throw new InvalidArgumentException('Este orçamento não pode ser convertido.');
        }

        $record = $this->customers->upsert($customer);

        return DB::transaction(function () use ($record, $customer, $items, $sale, $cashier, $quote, $payment, $fulfillment) {
            $this->assertStock($items);

            $subtotal = $this->quotes->totals($items);

            $order = Order::query()->create([
                'number' => $this->generateNumber(),
                'user_id' => $cashier->id,
                'customer_id' => $record->id,
                'customer_type' => $record->type,
                'status' => OrderStatus::PendingReview,
                'source' => OrderSource::Pdv,
                'fulfillment' => $fulfillment,
                'payment_method' => $payment,
                'paid_at' => now(),
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'] ?? null,
                'customer_phone' => $customer['phone'] ?? null,
                'company_name' => $record->company_name,
                'trade_name' => $record->trade_name,
                'document' => $record->document,
                'subtotal_cents' => $subtotal,
                'shipping_cents' => 0,
                'total_cents' => $subtotal,
                'customer_notes' => $sale['notes'] ?? null,
                'admin_notes' => $quote ? 'Convertido do orçamento '.$quote->number : 'Venda PDV',
            ]);

            foreach ($items as $item) {
                $order->items()->create($this->quotes->itemPayload($item));
                $this->decrementStock($item);
            }

            $order->statusHistories()->create([
                'from_status' => null,
                'to_status' => OrderStatus::PendingReview->value,
                'user_id' => $cashier->id,
                'note' => 'Venda PDV paga via '.$payment->label().'.',
            ]);

            if ($quote) {
                $quote->update([
                    'status' => QuoteStatus::Converted,
                    'converted_order_id' => $order->id,
                    'customer_id' => $record->id,
                ]);
            }

            return $order->load('items');
        });
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    protected function assertStock(array $items): void
    {
        $quantities = [];

        foreach ($items as $item) {
            if (empty($item['product_id'])) {
                continue;
            }

            $productId = (int) $item['product_id'];
            $quantities[$productId] = ($quantities[$productId] ?? 0) + (int) $item['quantity'];
        }

        foreach ($quantities as $productId => $quantity) {
            $product = Product::query()->lockForUpdate()->find($productId);

            if (! $product || ! $product->is_active) {
                throw new InvalidArgumentException('Produto indisponível no PDV.');
            }

            if ($product->track_stock && $product->stock < $quantity) {
                throw new InvalidArgumentException('Estoque insuficiente para '.$product->name.'.');
            }
        }
    }

    /**
     * @param  array<string, mixed>  $item
     */
    protected function decrementStock(array $item): void
    {
        if (empty($item['product_id'])) {
            return;
        }

        $product = Product::query()->find($item['product_id']);

        if ($product?->track_stock) {
            $product->decrement('stock', (int) $item['quantity']);
        }
    }

    protected function generateNumber(): string
    {
        do {
            $number = 'MP-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Order::query()->where('number', $number)->exists());

        return $number;
    }
}
