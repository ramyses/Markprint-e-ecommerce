<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductOptionValue;
use InvalidArgumentException;

class ProductPricingService
{
    /**
     * @param  array<string, int|string>  $selectedOptions
     * @return array{unit_price_cents: int, personalization: array<string, array{option: string, label: string, value: string, adjustment_cents: int}>}
     */
    public function resolve(Product $product, array $selectedOptions = []): array
    {
        $product->loadMissing(['options.values']);

        $unitPrice = $product->price_cents;
        $personalization = [];

        foreach ($product->options->where('is_required', true) as $option) {
            if ($option->type === 'select' && empty($selectedOptions[$option->slug])) {
                throw new InvalidArgumentException('Selecione '.$option->name.'.');
            }
        }

        foreach ($selectedOptions as $optionSlug => $valueId) {
            if ($valueId === null || $valueId === '') {
                continue;
            }

            $value = ProductOptionValue::query()
                ->with('option')
                ->whereKey($valueId)
                ->whereHas('option', fn ($query) => $query->where('product_id', $product->id)->where('slug', $optionSlug))
                ->first();

            if (! $value) {
                throw new InvalidArgumentException('Opção inválida para este produto.');
            }

            $unitPrice += $value->price_adjustment_cents;
            $personalization[$optionSlug] = [
                'option' => $value->option->name,
                'label' => $value->label,
                'value' => $value->value,
                'adjustment_cents' => $value->price_adjustment_cents,
            ];
        }

        return [
            'unit_price_cents' => $unitPrice,
            'personalization' => $personalization,
        ];
    }
}
