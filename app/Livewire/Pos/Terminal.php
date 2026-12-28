<?php

namespace App\Livewire\Pos;

use App\Enums\CustomerType;
use App\Enums\FulfillmentType;
use App\Enums\PaymentMethod;
use App\Enums\QuoteStatus;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\Quote;
use App\Services\CustomerDirectoryService;
use App\Services\PosSaleService;
use App\Services\ProductPricingService;
use App\Services\QuoteService;
use App\Support\BrazilianDocument;
use Closure;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use InvalidArgumentException;
use Livewire\Component;
use Livewire\WithFileUploads;

class Terminal extends Component
{
    use WithFileUploads;

    public string $productQuery = '';

    public ?int $selectedProductId = null;

    /** @var array<string, int|string> */
    public array $selectedOptions = [];

    public string $customText = '';

    public int $quantity = 1;

    public $artwork;

    /** @var list<array<string, mixed>> */
    public array $items = [];

    public string $customerQuery = '';

    public ?int $customerId = null;

    public string $customerType = 'company';

    public string $customerName = '';

    public string $customerEmail = '';

    public string $customerPhone = '';

    public string $companyName = '';

    public string $tradeName = '';

    public string $document = '';

    public string $fulfillment = 'pickup';

    public string $paymentMethod = 'pix';

    public string $notes = '';

    public ?int $quoteId = null;

    public ?int $lastQuoteId = null;

    public ?int $lastOrderId = null;

    public int $formNonce = 0;

    public string $flash = '';

    public function mount(): void
    {
        $this->authorizePos();
    }

    public function selectProduct(int $productId): void
    {
        $this->authorizePos();

        $product = Product::query()
            ->where('is_active', true)
            ->with(['options.values'])
            ->findOrFail($productId);

        $this->selectedProductId = $product->id;
        $this->selectedOptions = [];
        $this->customText = '';
        $this->quantity = 1;
        $this->artwork = null;
        $this->resetErrorBag();

        foreach ($product->options as $option) {
            if ($option->type === 'select' && $option->values->isNotEmpty()) {
                $this->selectedOptions[$option->slug] = $option->values->first()->id;
            }
        }
    }

    public function addItem(ProductPricingService $pricing): void
    {
        $this->authorizePos();

        $product = Product::query()
            ->where('is_active', true)
            ->with(['options.values'])
            ->findOrFail($this->selectedProductId);

        $this->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:5000'],
            'customText' => [$product->allows_custom_text ? 'nullable' : 'prohibited', 'string', 'max:500'],
            'artwork' => [
                $product->allows_artwork_upload ? 'nullable' : 'prohibited',
                'file',
                'mimes:png,jpg,jpeg,pdf',
                'max:10240',
            ],
        ]);

        try {
            $priced = $pricing->resolve($product, $this->selectedOptions);
        } catch (InvalidArgumentException $exception) {
            $this->addError('selectedOptions', $exception->getMessage());

            return;
        }

        $alreadyInCart = collect($this->items)
            ->where('product_id', $product->id)
            ->sum('quantity');

        if ($product->track_stock && ($alreadyInCart + $this->quantity) > $product->stock) {
            $this->addError('quantity', 'Estoque insuficiente para '.$product->name.'.');

            return;
        }

        $artworkPath = null;
        if ($this->artwork) {
            $artworkPath = $this->artwork->store('personalizations/'.now()->format('Y/m'), 'local');
        }

        $this->items[] = [
            'key' => uniqid('item_', true),
            'product_id' => $product->id,
            'product_name' => $product->name,
            'sku' => $product->sku,
            'quantity' => $this->quantity,
            'unit_price_cents' => $priced['unit_price_cents'],
            'total_cents' => $priced['unit_price_cents'] * $this->quantity,
            'personalization' => $priced['personalization'] ?: null,
            'artwork_path' => $artworkPath,
            'custom_text' => $this->customText !== '' ? $this->customText : null,
        ];

        $this->artwork = null;
        $this->customText = '';
        $this->quantity = 1;
        $this->formNonce++;
        $this->flash = $product->name.' adicionado.';
        $this->lastOrderId = null;
        $this->lastQuoteId = null;
    }

    public function updateItemQuantity(string $key, int $quantity): void
    {
        $this->authorizePos();

        foreach ($this->items as $index => $item) {
            if ($item['key'] !== $key) {
                continue;
            }

            if ($quantity < 1) {
                $this->removeItem($key);

                return;
            }

            $quantity = min(5000, $quantity);
            $this->items[$index]['quantity'] = $quantity;
            $this->items[$index]['total_cents'] = $item['unit_price_cents'] * $quantity;
        }
    }

    public function removeItem(string $key): void
    {
        $this->authorizePos();

        $this->items = array_values(array_filter(
            $this->items,
            function (array $item) use ($key): bool {
                if ($item['key'] !== $key) {
                    return true;
                }

                if (! empty($item['artwork_path']) && ! $this->quoteId) {
                    Storage::disk('local')->delete($item['artwork_path']);
                }

                return false;
            },
        ));
    }

    public function selectCustomer(int $customerId): void
    {
        $this->authorizePos();

        $customer = Customer::query()->findOrFail($customerId);

        $this->fillCustomer($customer->toArray() + [
            'type' => $customer->type->value,
            'document' => $customer->formattedDocument() ?? '',
        ]);
        $this->customerId = $customer->id;
        $this->customerQuery = '';
        $this->formNonce++;
    }

    public function saveQuote(QuoteService $quotes): void
    {
        $this->authorizePos();
        $this->validateSale(requirePayment: false);

        try {
            $quote = $quotes->save(
                $this->currentQuote(),
                $this->customerPayload(),
                $this->items,
                $this->notes !== '' ? $this->notes : null,
                auth()->user(),
            );
        } catch (InvalidArgumentException $exception) {
            $this->addError('sale', $exception->getMessage());

            return;
        }

        $this->quoteId = $quote->id;
        $this->lastQuoteId = $quote->id;
        $this->customerId = $quote->customer_id;
        $this->flash = 'Orçamento '.$quote->number.' salvo.';
    }

    public function completeSale(PosSaleService $sales): void
    {
        $this->authorizePos();
        $this->validateSale(requirePayment: true);

        try {
            $order = $sales->sell(
                $this->customerPayload(),
                $this->items,
                [
                    'payment_method' => $this->paymentMethod,
                    'fulfillment' => $this->fulfillment,
                    'notes' => $this->notes !== '' ? $this->notes : null,
                ],
                auth()->user(),
                $this->currentQuote(),
            );
        } catch (InvalidArgumentException $exception) {
            $this->addError('sale', $exception->getMessage());

            return;
        }

        $this->resetSale();
        $this->lastQuoteId = null;
        $this->lastOrderId = $order->id;
        $this->flash = 'Venda '.$order->number.' registrada.';
    }

    public function loadQuote(int $quoteId): void
    {
        $this->authorizePos();

        $quote = Quote::query()->with('items')->findOrFail($quoteId);

        if ($quote->status !== QuoteStatus::Draft) {
            $this->addError('sale', 'Só é possível reabrir orçamentos em rascunho.');

            return;
        }

        $this->resetSale();
        $this->quoteId = $quote->id;
        $this->customerId = $quote->customer_id;
        $this->customerType = $quote->customer_type->value;
        $this->customerName = $quote->customer_name;
        $this->customerEmail = $quote->customer_email ?? '';
        $this->customerPhone = $quote->customer_phone ?? '';
        $this->companyName = $quote->company_name ?? '';
        $this->tradeName = $quote->trade_name ?? '';
        $this->document = $quote->formattedDocument() ?? '';
        $this->notes = $quote->notes ?? '';
        $this->formNonce++;
        $this->items = $quote->items->map(fn ($item) => [
            'key' => 'quote_'.$item->id,
            'product_id' => $item->product_id,
            'product_name' => $item->product_name,
            'sku' => $item->sku,
            'quantity' => $item->quantity,
            'unit_price_cents' => $item->unit_price_cents,
            'total_cents' => $item->total_cents,
            'personalization' => $item->personalization,
            'artwork_path' => $item->artwork_path,
            'custom_text' => $item->custom_text,
        ])->all();
        $this->flash = 'Orçamento '.$quote->number.' aberto.';
    }

    public function cancelQuote(QuoteService $quotes): void
    {
        $this->authorizePos();

        $quote = $this->currentQuote();

        if (! $quote) {
            return;
        }

        try {
            $quotes->cancel($quote);
        } catch (InvalidArgumentException $exception) {
            $this->addError('sale', $exception->getMessage());

            return;
        }

        $this->resetSale();
        $this->flash = 'Orçamento cancelado.';
    }

    public function clearSale(): void
    {
        $this->authorizePos();
        $this->resetSale();
        $this->flash = 'Venda limpa.';
    }

    public function render(CustomerDirectoryService $directory)
    {
        $this->authorizePos();

        $products = Product::query()
            ->where('is_active', true)
            ->with(['category', 'options.values'])
            ->when($this->productQuery !== '', function ($query): void {
                $term = '%'.$this->productQuery.'%';
                $query->where(function ($inner) use ($term): void {
                    $inner->where('name', 'like', $term)
                        ->orWhere('sku', 'like', $term);
                });
            })
            ->orderBy('name')
            ->limit(24)
            ->get();

        $selectedProduct = $this->selectedProductId
            ? $products->firstWhere('id', $this->selectedProductId)
                ?? Product::query()->with(['options.values', 'category'])->find($this->selectedProductId)
            : null;

        return view('livewire.pos.terminal', [
            'products' => $products,
            'selectedProduct' => $selectedProduct,
            'customers' => $directory->search($this->customerQuery),
            'openQuotes' => Quote::query()
                ->with('items')
                ->where('status', QuoteStatus::Draft)
                ->latest()
                ->limit(8)
                ->get(),
            'subtotalCents' => collect($this->items)->sum('total_cents'),
            'paymentMethods' => PaymentMethod::cases(),
            'fulfillmentTypes' => FulfillmentType::cases(),
            'customerTypes' => CustomerType::cases(),
            'lastQuote' => $this->lastQuoteId ? Quote::query()->find($this->lastQuoteId) : null,
            'lastOrder' => $this->lastOrderId ? Order::query()->find($this->lastOrderId) : null,
        ])->layout('layouts.pos')->title('PDV — MarkPrint');
    }

    protected function authorizePos(): void
    {
        abort_unless(auth()->user()?->is_admin, 403);
    }

    protected function validateSale(bool $requirePayment): void
    {
        $this->validate([
            'items' => ['required', 'array', 'min:1'],
            'customerType' => ['required', Rule::enum(CustomerType::class)],
            'customerName' => ['required', 'string', 'max:255'],
            'customerEmail' => ['nullable', 'email', 'max:255'],
            'customerPhone' => ['nullable', 'string', 'max:30'],
            'companyName' => [$this->customerType === CustomerType::Company->value ? 'required' : 'nullable', 'string', 'max:255'],
            'tradeName' => ['nullable', 'string', 'max:255'],
            'document' => [
                $this->customerType === CustomerType::Company->value ? 'required' : 'nullable',
                'string',
                'max:18',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (blank($value)) {
                        return;
                    }

                    $digits = BrazilianDocument::digits((string) $value);

                    if ($this->customerType === CustomerType::Company->value && ! BrazilianDocument::isCnpj((string) $digits)) {
                        $fail('Informe um CNPJ válido.');
                    }

                    if ($this->customerType === CustomerType::Person->value && $digits && ! BrazilianDocument::isValid($digits)) {
                        $fail('Informe um CPF válido.');
                    }
                },
            ],
            'fulfillment' => ['required', Rule::enum(FulfillmentType::class)],
            'paymentMethod' => [$requirePayment ? 'required' : 'nullable', Rule::enum(PaymentMethod::class)],
            'notes' => ['nullable', 'string', 'max:2000'],
        ], [
            'items.required' => 'Inclua ao menos um item.',
            'items.min' => 'Inclua ao menos um item.',
            'customerName.required' => 'Informe o nome do contato.',
            'companyName.required' => 'Informe a razão social.',
            'document.required' => 'Informe o CNPJ.',
            'paymentMethod.required' => 'Selecione a forma de pagamento.',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    protected function customerPayload(): array
    {
        return [
            'type' => $this->customerType,
            'name' => $this->customerName,
            'email' => $this->customerEmail !== '' ? $this->customerEmail : null,
            'phone' => $this->customerPhone !== '' ? $this->customerPhone : null,
            'company_name' => $this->companyName !== '' ? $this->companyName : null,
            'trade_name' => $this->tradeName !== '' ? $this->tradeName : null,
            'document' => $this->document !== '' ? $this->document : null,
        ];
    }

    protected function currentQuote(): ?Quote
    {
        if (! $this->quoteId) {
            return null;
        }

        return Quote::query()->find($this->quoteId);
    }

    /**
     * @param  array<string, mixed>  $customer
     */
    protected function fillCustomer(array $customer): void
    {
        $this->customerType = $customer['type'] ?? CustomerType::Person->value;
        $this->customerName = $customer['name'] ?? '';
        $this->customerEmail = $customer['email'] ?? '';
        $this->customerPhone = $customer['phone'] ?? '';
        $this->companyName = $customer['company_name'] ?? '';
        $this->tradeName = $customer['trade_name'] ?? '';
        $this->document = $customer['document'] ?? '';
    }

    protected function resetSale(): void
    {
        $this->reset([
            'items',
            'customerId',
            'customerName',
            'customerEmail',
            'customerPhone',
            'companyName',
            'tradeName',
            'document',
            'notes',
            'quoteId',
            'selectedProductId',
            'selectedOptions',
            'customText',
            'artwork',
        ]);
        $this->customerType = CustomerType::Company->value;
        $this->fulfillment = FulfillmentType::Pickup->value;
        $this->paymentMethod = PaymentMethod::Pix->value;
        $this->quantity = 1;
        $this->formNonce++;
        $this->resetErrorBag();
    }
}
