<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Halaman pemesanan: daftar menu (sama seperti katalog) + tombol Pesan yang membuka modal. */
    public function index(Request $request): View
    {
        $query = Menu::query();

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('nama_menu', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->boolean('recommended')) {
            $query->where('is_recommended', true);
        }

        return view('pemesanan', ['menus' => $query->orderBy('id_menu')->get()]);
    }

    /** Sisa kuota tiap slot pengiriman pada tanggal tertentu (dipakai modal via fetch). */
    public function slots(Request $request): JsonResponse
    {
        $request->validate(['date' => ['required', 'date_format:Y-m-d']]);

        $booked = Order::whereDate('delivery_date', $request->date)
            ->whereIn('status', ['pending', 'paid'])
            ->selectRaw('time_slot, COUNT(*) as total')
            ->groupBy('time_slot')
            ->pluck('total', 'time_slot');

        $capacity = config('booking.slot_capacity');
        $date = $request->string('date')->toString();

        $slots = collect(config('booking.slots'))->map(function ($slot) use ($booked, $capacity, $date) {
            $started = $this->slotHasStarted($slot, $date);

            return [
                'slot' => $slot,
                'remaining' => $started ? 0 : max($capacity - ($booked[$slot] ?? 0), 0),
                'started' => $started,
            ];
        });

        return response()->json($slots->values());
    }

    /** Place Order: validasi -> hitung total -> simpan order + detail -> ke checkout. */
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'menu_id' => ['required', 'exists:menus,id_menu'],
            'quantity' => ['required', 'integer', 'min:1', 'max:20'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\- ]{8,20}$/'],
            'address' => ['required', 'string', 'min:10', 'max:500'],
            'delivery_date' => [
                'required', 'date_format:Y-m-d',
                'after_or_equal:today',
                'before_or_equal:'.now()->addDays(config('booking.max_days_ahead'))->toDateString(),
            ],
            'time_slot' => [
                'required',
                Rule::in(config('booking.slots')),
                function ($attribute, $value, $fail) use ($request) {
                    $date = $request->input('delivery_date');

                    if (
                        is_string($date)
                        && $date === today()->toDateString()
                        && is_string($value)
                        && in_array($value, config('booking.slots'), true)
                        && $this->slotHasStarted($value, $date)
                    ) {
                        $fail('Slot pengiriman sudah dimulai. Pilih slot lain atau tanggal berikutnya.');
                    }
                },
            ],
        ]);

        $order = DB::transaction(function () use ($data, $request) {
            // Cek kuota di dalam transaksi supaya tidak overbooking
            $used = Order::whereDate('delivery_date', $data['delivery_date'])
                ->where('time_slot', $data['time_slot'])
                ->whereIn('status', ['pending', 'paid'])
                ->lockForUpdate()
                ->count();

            if ($used >= config('booking.slot_capacity')) {
                return null;
            }

            // Harga selalu dari database, bukan dari input client
            $menu = Menu::findOrFail($data['menu_id']);
            $subtotal = $menu->harga * $data['quantity'];

            $order = Order::create([
                'user_id' => $request->user()->id,
                'order_code' => Order::generateCode(),
                'phone' => $data['phone'],
                'address' => $data['address'],
                'delivery_date' => $data['delivery_date'],
                'time_slot' => $data['time_slot'],
                'total_price' => $subtotal,
                'status' => 'pending',
            ]);

            $order->details()->create([
                'menu_id' => $menu->id_menu,
                'quantity' => $data['quantity'],
                'price' => $menu->harga,
                'subtotal' => $subtotal,
            ]);

            return $order;
        });

        if (! $order) {
            return back()->withInput()->withErrors([
                'time_slot' => 'Slot waktu ini sudah penuh. Pilih slot atau tanggal lain.',
            ])->with('open_order_modal', true);
        }

        return redirect()->route('checkout.show', $order);
    }

    private function slotHasStarted(string $slot, string $date): bool
    {
        if ($date !== today()->toDateString()) {
            return false;
        }

        [$start] = explode(' - ', $slot, 2);

        return $start <= now()->format('H:i');
    }
}
