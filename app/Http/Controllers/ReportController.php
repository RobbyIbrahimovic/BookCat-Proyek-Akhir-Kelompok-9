<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderDetail;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $request->merge([
            'start_date' => $request->input('start_date', now()->startOfMonth()->toDateString()),
            'end_date' => $request->input('end_date', now()->toDateString()),
            'status_pembayaran' => $request->input('status_pembayaran', 'all'),
            'metode_pembayaran' => $request->input('metode_pembayaran', 'all'),
        ]);

        $filters = $request->validate([
            'start_date' => ['required', 'date_format:Y-m-d'],
            'end_date' => ['required', 'date_format:Y-m-d', 'after_or_equal:start_date'],
            'status_pembayaran' => ['required', Rule::in(['all', 'pending', 'paid', 'cancelled'])],
            'metode_pembayaran' => ['required', Rule::in(['all', 'dana', 'gopay'])],
        ]);

        $startDate = $filters['start_date'];
        $endDate = $filters['end_date'];
        $statusPembayaran = $filters['status_pembayaran'];
        $metodePembayaran = $filters['metode_pembayaran'];

        $query = Order::with(['user', 'details.menu'])
            ->whereDate('created_at', '>=', $startDate)
            ->whereDate('created_at', '<=', $endDate);

        if ($statusPembayaran !== 'all') {
            $query->where('status', $statusPembayaran);
        }

        if ($metodePembayaran !== 'all') {
            $query->where('payment_method', $metodePembayaran);
        }

        $totalTransaksi = (clone $query)->count();
        $totalNominal = (clone $query)->sum('total_price');
        $paidOrders = (clone $query)->where('status', 'paid');
        $totalOmzetPaid = (clone $paidOrders)->sum('total_price');
        $paidOrderCount = (clone $paidOrders)->count();
        $totalPorsiTerjual = OrderDetail::whereIn('order_id', (clone $paidOrders)->select('id'))
            ->sum('quantity');
        $rataRataOrder = $paidOrderCount > 0 ? $totalOmzetPaid / $paidOrderCount : 0;

        $orders = $query->latest()->get();

        return view('admin.report', compact(
            'orders',
            'startDate',
            'endDate',
            'statusPembayaran',
            'metodePembayaran',
            'totalTransaksi',
            'totalNominal',
            'totalOmzetPaid',
            'totalPorsiTerjual',
            'rataRataOrder'
        ));
    }
}
