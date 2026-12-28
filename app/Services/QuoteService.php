<?php

namespace App\Services;

use App\Enums\QuoteStatus;
use App\Models\Quote;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use InvalidArgumentException;

class QuoteService
{
    public function __construct(private readonly CustomerDirectoryService $customers) {}

    /**
     * @param  array<string, mixed>  $customer
     * @param  list<array<string, mixed>>  $items
     */
    public function save(?Quote $quote, array $customer, array $items, ?string $notes, User $cashier): Quote
    {
        if ($items === []) {
            throw new InvalidArgumentException('Inclua ao menos um item no orçamento.');
        }

        if ($quote && $quote->status !== QuoteStatus::Draft) {
            throw new InvalidArgumentException('Só é possível editar orçamentos em rascunho.');
        }

        $record = $this->customers->upsert($customer);
        $totals = $this->totals($items);

        return DB::transaction(function () use ($quote, $record, $customer, $items, $notes, $cashier, $totals) {
            $payload = [
                'customer_id' => $record->id,
                'user_id' => $cashier->id,
                'status' => QuoteStatus::Draft,
                'customer_type' => $record->type,
                'customer_name' => $customer['name'],
                'customer_email' => $customer['email'] ?? null,
                'customer_phone' => $customer['phone'] ?? null,
                'company_name' => $record->company_name,
                'trade_name' => $record->trade_name,
                'document' => $record->document,
                'subtotal_cents' => $totals,
                'total_cents' => $totals,
                'notes' => $notes,
            ];

            if ($quote) {
                $quote->update($payload);
                $quote->items()->delete();
            } else {
                $quote = Quote::query()->create([
                    ...$payload,
                    'number' => $this->generateNumber(),
                ]);
            }

            foreach ($items as $item) {
                $quote->items()->create($this->itemPayload($item));
            }

            return $quote->fresh(['items', 'customer']);
        });
    }

    public function cancel(Quote $quote): Quote
    {
        if ($quote->status !== QuoteStatus::Draft) {
            throw new InvalidArgumentException('Só é possível cancelar orçamentos em rascunho.');
        }

        $quote->update(['status' => QuoteStatus::Cancelled]);

        return $quote->fresh(['items']);
    }

    /**
     * @param  list<array<string, mixed>>  $items
     */
    public function totals(array $items): int
    {
        return (int) collect($items)->sum(fn (array $item): int => (int) $item['total_cents']);
    }

    /**
     * @param  array<string, mixed>  $item
     * @return array<string, mixed>
     */
    public function itemPayload(array $item): array
    {
        return [
            'product_id' => $item['product_id'] ?? null,
            'product_name' => $item['product_name'],
            'sku' => $item['sku'] ?? null,
            'quantity' => $item['quantity'],
            'unit_price_cents' => $item['unit_price_cents'],
            'total_cents' => $item['total_cents'],
            'personalization' => $item['personalization'] ?? null,
            'artwork_path' => $item['artwork_path'] ?? null,
            'custom_text' => $item['custom_text'] ?? null,
        ];
    }

    protected function generateNumber(): string
    {
        do {
            $number = 'ORC-'.now()->format('ymd').'-'.Str::upper(Str::random(4));
        } while (Quote::query()->where('number', $number)->exists());

        return $number;
    }
}
