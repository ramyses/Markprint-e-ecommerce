<?php

namespace App\Services;

use App\Enums\CustomerType;
use App\Models\Customer;
use App\Support\BrazilianDocument;
use Illuminate\Database\Eloquent\Collection;
use InvalidArgumentException;

class CustomerDirectoryService
{
    /**
     * @return Collection<int, Customer>
     */
    public function search(string $term, int $limit = 8): Collection
    {
        $term = trim($term);

        if ($term === '') {
            return Customer::query()->latest()->limit($limit)->get();
        }

        $digits = BrazilianDocument::digits($term);

        return Customer::query()
            ->where(function ($query) use ($term, $digits): void {
                $query->where('name', 'like', '%'.$term.'%')
                    ->orWhere('company_name', 'like', '%'.$term.'%')
                    ->orWhere('trade_name', 'like', '%'.$term.'%')
                    ->orWhere('email', 'like', '%'.$term.'%')
                    ->orWhere('phone', 'like', '%'.$term.'%');

                if ($digits) {
                    $query->orWhere('document', 'like', '%'.$digits.'%');
                }
            })
            ->orderBy('name')
            ->limit($limit)
            ->get();
    }

    /**
     * @param  array{
     *     type: string,
     *     name: string,
     *     email?: string|null,
     *     phone?: string|null,
     *     company_name?: string|null,
     *     trade_name?: string|null,
     *     document?: string|null,
     *     notes?: string|null
     * }  $data
     */
    public function upsert(array $data): Customer
    {
        $type = CustomerType::from($data['type']);
        $document = BrazilianDocument::digits($data['document'] ?? null);

        if ($type === CustomerType::Company) {
            if (blank($data['company_name'] ?? null)) {
                throw new InvalidArgumentException('Informe a razão social da empresa.');
            }

            if ($document === null || ! BrazilianDocument::isCnpj($document)) {
                throw new InvalidArgumentException('Informe um CNPJ válido.');
            }
        } elseif ($document !== null && ! BrazilianDocument::isValid($document)) {
            throw new InvalidArgumentException('Informe um CPF ou CNPJ válido.');
        }

        $payload = [
            'type' => $type,
            'name' => $data['name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'] ?? null,
            'company_name' => $type === CustomerType::Company ? ($data['company_name'] ?? null) : null,
            'trade_name' => $type === CustomerType::Company ? ($data['trade_name'] ?? null) : null,
            'document' => $document,
            'notes' => $data['notes'] ?? null,
        ];

        if ($document) {
            $existing = Customer::query()->where('document', $document)->first();

            if ($existing) {
                $existing->update($this->withoutBlankOverwrites($payload, $existing));

                return $existing->fresh();
            }

            return Customer::query()->create($payload);
        }

        if (! empty($data['phone'])) {
            $existing = Customer::query()
                ->where('phone', $data['phone'])
                ->where('type', $type)
                ->first();

            if ($existing) {
                $existing->update($this->withoutBlankOverwrites($payload, $existing));

                return $existing->fresh();
            }
        }

        return Customer::query()->create($payload);
    }

    /**
     * @param  array<string, mixed>  $payload
     * @return array<string, mixed>
     */
    protected function withoutBlankOverwrites(array $payload, Customer $existing): array
    {
        foreach (['email', 'phone', 'company_name', 'trade_name', 'notes'] as $field) {
            if (blank($payload[$field] ?? null) && filled($existing->{$field})) {
                $payload[$field] = $existing->{$field};
            }
        }

        return $payload;
    }
}
