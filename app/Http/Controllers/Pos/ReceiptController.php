<?php

namespace App\Http\Controllers\Pos;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Quote;
use Illuminate\View\View;

class ReceiptController extends Controller
{
    public function order(Order $order): View
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $order->load('items');

        return view('pos.receipt-order', compact('order'));
    }

    public function quote(Quote $quote): View
    {
        abort_unless(auth()->user()?->is_admin, 403);

        $quote->load('items');

        return view('pos.receipt-quote', compact('quote'));
    }
}
