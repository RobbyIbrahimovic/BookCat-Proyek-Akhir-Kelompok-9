<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout {{ $order->order_code }} · BookCat</title>
  <style>
    :root{--ink:#1f2a44;--muted:#5b6577;--line:#e3e7ee;--accent:#0f766e;--bg:#f6f8fb;--surface:#fff}
    @media (prefers-color-scheme:dark){:root{--ink:#e8ecf4;--muted:#9aa5b8;--line:#2a3550;--bg:#0f1626;--surface:#172036}}
    *{box-sizing:border-box}
    body{margin:0;background:var(--bg);color:var(--ink);font-family:system-ui,sans-serif;line-height:1.5}
    main{max-width:880px;margin:0 auto;padding:24px 16px;display:grid;gap:20px;grid-template-columns:1.1fr .9fr}
    @media (max-width:760px){main{grid-template-columns:1fr}}
    section{background:var(--surface);border:1px solid var(--line);border-radius:12px;padding:20px}
    h1{grid-column:1/-1;margin:0;font-size:1.4rem}
    h2{margin:0 0 12px;font-size:1.05rem}
    dl{display:grid;grid-template-columns:auto 1fr;gap:6px 14px;margin:0}
    dt{color:var(--muted)} dd{margin:0}
    table{width:100%;border-collapse:collapse;margin-top:14px;font-size:.92rem}
    th,td{text-align:left;padding:8px 0;border-bottom:1px solid var(--line)}
    td:last-child,th:last-child{text-align:right}
    .total td{font-weight:700;border-bottom:0}
    .methods{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px}
    .method{border:1px solid var(--line);border-radius:8px;padding:10px;cursor:pointer;font-weight:600;display:block}
    .method input{position:absolute;opacity:0}
    .method:has(input:checked){border-color:var(--accent);box-shadow:inset 0 0 0 1px var(--accent)}
    .method:has(input:focus-visible){outline:2px solid var(--accent);outline-offset:2px}
    label.f{display:block;font-size:.85rem;font-weight:600;margin:12px 0 4px}
    input.t{width:100%;padding:9px 10px;border:1px solid var(--line);border-radius:8px;font:inherit;background:transparent;color:inherit}
    .err{color:#dc2626;font-size:.82rem;margin-top:4px}
    button.pay{margin-top:18px;width:100%;padding:12px;border:0;border-radius:8px;background:var(--accent);color:#fff;font:inherit;font-weight:700;cursor:pointer}
    .note{font-size:.8rem;color:var(--muted);margin-top:10px}
    .ok{background:#ecfdf5;color:#065f46;border:1px solid #a7f3d0;padding:12px;border-radius:8px;margin-bottom:14px}
    .badge{display:inline-block;padding:2px 10px;border-radius:99px;font-size:.8rem;font-weight:700;background:#fef3c7;color:#92400e}
    .badge.paid{background:#d1fae5;color:#065f46}
  </style>
</head>
<body>
<main>
  <h1>Checkout</h1>

  <section>
    <h2>Ringkasan pesanan</h2>
    <dl>
      <dt>Kode</dt><dd>{{ $order->order_code }}</dd>
      <dt>Status</dt><dd><span class="badge {{ $order->status }}">{{ $order->status === 'paid' ? 'Lunas' : ($order->status === 'pending' ? 'Menunggu pembayaran' : 'Dibatalkan') }}</span></dd>
      <dt>Pengambilan</dt><dd>{{ $order->pickup_date->translatedFormat('l, d F Y') }}, {{ $order->time_slot }}</dd>
      <dt>Telepon</dt><dd>{{ $order->phone }}</dd>
      <dt>Alamat</dt><dd>{{ $order->address }}</dd>
    </dl>

    <table>
      <thead><tr><th>Menu</th><th>Qty</th><th>Subtotal</th></tr></thead>
      <tbody>
      @foreach ($order->details as $d)
        <tr><td>{{ $d->menu->nama_menu }}<br><small style="color:var(--muted)">Rp {{ number_format($d->price, 0, ',', '.') }}</small></td>
            <td>{{ $d->quantity }}</td><td>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td></tr>
      @endforeach
        <tr class="total"><td colspan="2">Total</td><td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td></tr>
      </tbody>
    </table>
  </section>

  <section>
    @if ($order->status === 'paid')
      @if (session('success'))<div class="ok">{{ session('success') }}</div>@endif
      <h2>Pembayaran diterima</h2>
      <dl>
        <dt>Metode</dt><dd>{{ strtoupper($order->payment_method) }}</dd>
        <dt>Referensi</dt><dd>{{ $order->payment_reference }}</dd>
        <dt>Waktu</dt><dd>{{ $order->paid_at->format('d/m/Y H:i') }}</dd>
      </dl>
    @elseif ($order->status === 'pending')
      <h2>Bayar dengan e-wallet</h2>
      <form method="POST" action="{{ route('checkout.pay', $order) }}">
        @csrf
        <div class="methods">
          <label class="method"><input type="radio" name="payment_method" value="dana" {{ old('payment_method', 'dana') === 'dana' ? 'checked' : '' }}> DANA</label>
          <label class="method"><input type="radio" name="payment_method" value="gopay" {{ old('payment_method') === 'gopay' ? 'checked' : '' }}> GoPay</label>
        </div>
        @error('payment_method')<div class="err">{{ $message }}</div>@enderror

        <label class="f" for="wp">Nomor e-wallet</label>
        <input class="t" id="wp" name="wallet_phone" type="tel" value="{{ old('wallet_phone', $order->phone) }}">
        @error('wallet_phone')<div class="err">{{ $message }}</div>@enderror

        <label class="f" for="pin">PIN (6 digit)</label>
        <input class="t" id="pin" name="pin" type="password" inputmode="numeric" maxlength="6" autocomplete="off">
        @error('pin')<div class="err">{{ $message }}</div>@enderror

        <button class="pay" type="submit">Bayar Rp {{ number_format($order->total_price, 0, ',', '.') }}</button>
        <p class="note">Ini simulasi pembayaran untuk keperluan tugas, tidak ada uang yang diproses. PIN 000000 mensimulasikan pembayaran gagal.</p>
      </form>
    @else
      <h2>Pesanan dibatalkan</h2>
    @endif
  </section>
</main>
</body>
</html>
