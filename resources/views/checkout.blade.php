<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout {{ $order->order_code }} — BookCat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root{--bg-canvas:#EAEF9D;--card-container:#C1D95C;--card-item:#80B155;--primary-green:#498428;--dark-green:#336A29;--white-soft:#F9FBE7;--shadow-soft:0 10px 25px rgba(51,106,41,.14)}
    *{margin:0;padding:0;box-sizing:border-box}
    body{font-family:'Plus Jakarta Sans',sans-serif;background:var(--bg-canvas);color:var(--dark-green);line-height:1.6}
    header{position:sticky;top:0;z-index:100;background:rgba(234,239,157,.94);backdrop-filter:blur(10px);border-bottom:2px solid rgba(51,106,41,.12)}
    .navbar{max-width:1140px;margin:0 auto;padding:16px 24px;display:flex;align-items:center;justify-content:space-between}
    .logo{font-family:'Fredoka',sans-serif;font-size:2rem;font-weight:700;color:var(--dark-green);text-decoration:none}
    .nav-links{list-style:none;display:flex;gap:20px}
    .nav-links a{text-decoration:none;color:var(--dark-green);font-weight:700;font-size:.95rem}
    main{max-width:960px;margin:28px auto 60px;padding:0 20px;display:grid;gap:24px;grid-template-columns:1.1fr .9fr}
    @media (max-width:780px){main{grid-template-columns:1fr}}
    h1{grid-column:1/-1;font-family:'Fredoka',sans-serif;font-size:2.1rem}
    section{background:var(--card-container);border:2px solid rgba(51,106,41,.25);border-radius:26px;padding:26px;box-shadow:var(--shadow-soft)}
    h2{font-family:'Fredoka',sans-serif;font-size:1.3rem;margin-bottom:12px}
    dl{display:grid;grid-template-columns:auto 1fr;gap:6px 14px}
    dd{margin:0;font-weight:600}
    .items{margin-top:16px;display:grid;gap:10px}
    .item{display:grid;grid-template-columns:64px 1fr auto;gap:12px;align-items:center;background:var(--white-soft);border-radius:16px;padding:10px}
    .item img{width:64px;height:64px;object-fit:cover;border-radius:12px;background:#DCDCDC}
    .item small{display:block;font-weight:500}
    .total{display:flex;justify-content:space-between;font-weight:700;font-size:1.15rem;margin-top:14px;padding-top:12px;border-top:2px solid rgba(51,106,41,.25)}
    .methods{display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:14px}
    .method{position:relative;border:2px solid var(--primary-green);background:var(--white-soft);border-radius:14px;padding:10px;cursor:pointer;font-weight:700;text-align:center}
    .method input{position:absolute;opacity:0}
    .method:has(input:checked){background:var(--primary-green);color:var(--white-soft)}
    .method:has(input:focus-visible){outline:2px solid var(--dark-green);outline-offset:2px}
    label.f{display:block;font-size:.85rem;font-weight:700;margin:12px 0 4px}
    input.t{width:100%;padding:9px 14px;border:2px solid var(--primary-green);border-radius:14px;background:#fff;font:inherit;color:var(--dark-green)}
    .err{color:#b91c1c;font-size:.82rem;font-weight:600;margin-top:4px}
    button.pay{margin-top:18px;width:100%;padding:12px;border:0;border-radius:999px;background:var(--primary-green);color:var(--white-soft);font:inherit;font-weight:700;cursor:pointer}
    button.pay:hover{background:var(--dark-green)}
    .note{font-size:.8rem;margin-top:10px;opacity:.85}
    .ok{background:var(--white-soft);border:2px solid var(--primary-green);padding:12px;border-radius:14px;margin-bottom:14px;font-weight:700}
    .badge{display:inline-block;padding:2px 12px;border-radius:999px;font-size:.8rem;font-weight:700;background:var(--bg-canvas)}
    .badge.paid{background:var(--primary-green);color:var(--white-soft)}
  </style>
</head>
<body>
<header>
  <nav class="navbar">
    <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="logo">🍰 BookCat</a>
    <ul class="nav-links">
      <li><a href="{{ Route::has('home') ? route('home') : url('/') }}">Beranda</a></li>
      <li><a href="{{ Route::has('catalog.index') ? route('catalog.index') : '#' }}">Katalog Menu</a></li>
      <li><a href="{{ route('pemesanan') }}">Pemesanan</a></li>
    </ul>
  </nav>
</header>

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

    <div class="items">
      @foreach ($order->details as $d)
        <div class="item">
          <img src="{{ \App\Support\MenuImage::url($d->menu) }}" alt="{{ $d->menu?->nama_menu }}">
          <div>{{ $d->menu?->nama_menu }}<small>{{ $d->quantity }} × Rp {{ number_format($d->price, 0, ',', '.') }}</small></div>
          <strong>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</strong>
        </div>
      @endforeach
    </div>
    <div class="total"><span>Total</span><span>Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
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
