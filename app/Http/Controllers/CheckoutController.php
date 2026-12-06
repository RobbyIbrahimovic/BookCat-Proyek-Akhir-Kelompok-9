<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function show(Request $request, Order $order): View
    {
        $this->authorizeOrder($request, $order);

        $order->load('details.menu');

        return view('checkout', compact('order'));
    }

    /**
     * SIMULASI pembayaran E-Wallet (tidak terhubung ke DANA/GoPay asli).
     * PIN 6 digit apa pun dianggap berhasil, kecuali 000000 yang mensimulasikan gagal.
     */
    public function pay(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        if ($order->status !== 'pending') {
            return redirect()->route('checkout.show', $order);
        }

        $data = $request->validate([
            'payment_method' => ['required', 'in:dana,gopay'],
            'wallet_phone' => ['required', 'string', 'regex:/^[0-9+\- ]{8,20}$/'],
            'pin' => ['required', 'digits:6'],
        ]);

        if ($data['pin'] === '000000') {
            return back()->withInput($request->except('pin'))
                ->withErrors(['pin' => 'Pembayaran gagal (simulasi). Coba PIN lain.']);
        }

        $order->update([
            'status' => 'paid',
            'payment_method' => $data['payment_method'],
            'payment_reference' => strtoupper($data['payment_method']) . '-' . Str::upper(Str::random(10)),
            'paid_at' => now(),
        ]);

        return redirect()->route('checkout.show', $order)->with('success', 'Pembayaran berhasil.');
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        $this->authorizeOrder($request, $order);

        if ($order->status !== 'pending') {
            return redirect()->route('checkout.show', $order)
                ->with('error', 'Pesanan hanya bisa dibatalkan sebelum pembayaran.');
        }

        $order->update([
            'status' => 'cancelled',
            'fulfillment_status' => 'dibatalkan',
        ]);

        return redirect()->route('checkout.show', $order)
            ->with('success', 'Pesanan berhasil dibatalkan.');
    }

    private function authorizeOrder(Request $request, Order $order): void
    {
        abort_unless($order->user_id === $request->user()->id, 403);
    }
}
