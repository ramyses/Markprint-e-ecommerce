<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::query()
            ->where('user_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('store.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);

        $order->load(['items', 'statusHistories']);

        return view('store.orders.show', compact('order'));
    }

    public function downloadArtwork(Request $request, Order $order, int $item): StreamedResponse
    {
        $this->authorizeOrder($request, $order);

        $orderItem = $order->items()->whereKey($item)->firstOrFail();
        abort_unless($orderItem->artwork_path && Storage::disk('local')->exists($orderItem->artwork_path), 404);

        return Storage::disk('local')->download($orderItem->artwork_path);
    }

    protected function authorizeOrder(Request $request, Order $order): void
    {
        $user = $request->user();

        if ($user?->is_admin) {
            return;
        }

        if ($user && $order->user_id === $user->id) {
            return;
        }

        // Guest: allow viewing right after checkout via session flash ownership by email match is weak;
        // require auth for listing; for show allow if email matches session recent order.
        $recent = session('recent_order_id');
        if ($recent && (int) $recent === $order->id) {
            return;
        }

        abort(403);
    }
}
