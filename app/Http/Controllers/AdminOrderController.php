<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminOrderController extends Controller
{
    public function updateStatus(Request $request, Order $order): RedirectResponse
    {
        $data = $request->validate([
            'fulfillment_status' => ['required', Rule::in(Order::FULFILLMENT_STATUSES)],
        ]);

        $order->update($data);

        return back()->with('success', "Status pesanan {$order->order_code} berhasil diperbarui.");
    }
}
