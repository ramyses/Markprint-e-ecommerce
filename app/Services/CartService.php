<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductOptionValue;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class CartService
{
    public function current(?User $user = null): Cart
    {
        $user ??= auth()->user();
        $token = session('cart_token');

        if ($user) {
            $cart = Cart::query()->firstOrCreate(
                ['user_id' => $user->id],
                ['token' => $token ?: (string) Str::uuid()],
            );

            if ($token && $token !== $cart->token) {
                $this->mergeGuestCart($token, $cart);
            }

            session(['cart_token' => $cart->token]);

            return $cart->load('items.product');
        }

        if (! $token) {
            $token = (string) Str::uuid();
            session(['cart_token' => $token]);
        }

        return Cart::query()->firstOrCreate(
            ['token' => $token],
            ['user_id' => null],
        )->load('items.product');
    }

    public function add(
        Product $product,
        int $quantity,
        array $selectedOptions = [],
        ?string $customText = null,
        ?UploadedFile $artwork = null,
    ): CartItem {
        $cart = $this->current();
        $unitPrice = $product->price_cents;
        $personalization = [];

        foreach ($selectedOptions as $optionSlug => $valueId) {
            $value = ProductOptionValue::query()
                ->with('option')
                ->whereKey($valueId)
                ->whereHas('option', fn ($q) => $q->where('product_id', $product->id)->where('slug', $optionSlug))
                ->firstOrFail();

            $unitPrice += $value->price_adjustment_cents;
            $personalization[$optionSlug] = [
                'option' => $value->option->name,
                'label' => $value->label,
                'value' => $value->value,
                'adjustment_cents' => $value->price_adjustment_cents,
            ];
        }

        $artworkPath = null;
        if ($artwork) {
            $artworkPath = $artwork->store('personalizations/'.now()->format('Y/m'), 'local');
        }

        return $cart->items()->create([
            'product_id' => $product->id,
            'quantity' => max(1, $quantity),
            'unit_price_cents' => $unitPrice,
            'personalization' => $personalization ?: null,
            'artwork_path' => $artworkPath,
            'custom_text' => $customText,
        ]);
    }

    public function updateQuantity(CartItem $item, int $quantity): void
    {
        if ($quantity < 1) {
            $this->remove($item);

            return;
        }

        $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): void
    {
        if ($item->artwork_path) {
            Storage::disk('local')->delete($item->artwork_path);
        }

        $item->delete();
    }

    public function clear(Cart $cart): void
    {
        foreach ($cart->items as $item) {
            $this->remove($item);
        }
    }

    protected function mergeGuestCart(string $guestToken, Cart $userCart): void
    {
        $guestCart = Cart::query()->where('token', $guestToken)->whereNull('user_id')->first();

        if (! $guestCart || $guestCart->id === $userCart->id) {
            return;
        }

        foreach ($guestCart->items as $item) {
            $item->update(['cart_id' => $userCart->id]);
        }

        $guestCart->delete();
    }
}
