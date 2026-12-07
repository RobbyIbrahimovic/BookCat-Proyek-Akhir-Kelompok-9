<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Checkout — BookCat</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fredoka:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <style>
    :root {
      --bg-canvas: #EAEF9D;
      --card-container: #C1D95C;
      --card-item: #80B155;
      --primary-green: #498428;
      --dark-green: #336A29;
      --white-soft: #F9FBE7;
      --shadow-soft: 0 10px 25px rgba(51, 106, 41, 0.14);
    }

    * {
      box-sizing: border-box;
    }

    body {
      min-height: 100vh;
      margin: 0;
      background: var(--bg-canvas);
      color: var(--dark-green);
      font-family: 'Plus Jakarta Sans', sans-serif;
      line-height: 1.6;
    }

    a {
      color: inherit;
    }

    .site-header {
      position: sticky;
      top: 0;
      z-index: 10;
      border-bottom: 2px solid rgba(51, 106, 41, 0.12);
      background: rgba(234, 239, 157, 0.96);
      backdrop-filter: blur(10px);
    }

    .navbar {
      width: min(1140px, 100%);
      min-height: 78px;
      margin: 0 auto;
      padding: 14px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 20px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 8px;
      color: var(--dark-green);
      font-family: 'Fredoka', sans-serif;
      font-size: 1.8rem;
      font-weight: 700;
      line-height: 1;
      text-decoration: none;
      white-space: nowrap;
    }

    .brand-emoji {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.55rem;
    }

    .nav-links {
      display: flex;
      align-items: center;
      gap: 22px;
    }

    .nav-links a {
      font-size: 0.9rem;
      font-weight: 700;
      text-decoration: none;
    }

    .nav-links a:hover {
      text-decoration: underline;
      text-underline-offset: 4px;
    }

    .checkout-container {
      width: min(1140px, 100%);
      margin: 0 auto;
      padding: 32px 20px 56px;
    }

    .checkout-heading {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 16px;
      margin-bottom: 22px;
    }

    .eyebrow {
      margin: 0 0 3px;
      color: var(--primary-green);
      font-size: 0.8rem;
      font-weight: 700;
      letter-spacing: 0.1em;
      text-transform: uppercase;
    }

    h1,
    h2,
    h3 {
      font-family: 'Fredoka', sans-serif;
    }

    h1 {
      margin: 0;
      font-size: clamp(2rem, 4vw, 2.7rem);
      line-height: 1.15;
    }

    .status-badge {
      display: inline-flex;
      align-items: center;
      padding: 7px 14px;
      border: 1px solid transparent;
      border-radius: 999px;
      font-size: 0.82rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .status-pending {
      border-color: #b88925;
      background: #fff1bd;
      color: #76520c;
    }

    .status-paid {
      border-color: var(--primary-green);
      background: #e4f0bd;
      color: var(--dark-green);
    }

    .status-cancelled {
      border-color: #b45b4e;
      background: #fde4df;
      color: #87392f;
    }

    .checkout-grid {
      display: grid;
      grid-template-columns: minmax(0, 1.1fr) minmax(320px, 0.9fr);
      align-items: start;
      gap: 22px;
    }

    .panel {
      min-width: 0;
      padding: clamp(20px, 3vw, 30px);
      border: 2px solid rgba(51, 106, 41, 0.3);
      border-radius: 26px;
      background: var(--card-container);
      box-shadow: var(--shadow-soft);
    }

    .panel-heading {
      display: flex;
      align-items: flex-start;
      justify-content: space-between;
      gap: 12px;
      margin-bottom: 20px;
    }

    .panel-heading h2 {
      margin: 0;
      font-size: 1.55rem;
    }

    .order-code {
      padding: 5px 10px;
      border: 1px solid rgba(51, 106, 41, 0.25);
      border-radius: 999px;
      background: rgba(249, 251, 231, 0.65);
      font-size: 0.75rem;
      font-weight: 700;
      white-space: nowrap;
    }

    .order-meta {
      display: grid;
      grid-template-columns: minmax(92px, 0.35fr) minmax(0, 1fr);
      gap: 10px 14px;
      margin: 0;
      padding-bottom: 20px;
      border-bottom: 1px solid rgba(51, 106, 41, 0.22);
    }

    .order-meta dt {
      color: rgba(51, 106, 41, 0.75);
      font-size: 0.88rem;
      font-weight: 600;
    }

    .order-meta dd {
      min-width: 0;
      margin: 0;
      font-size: 0.9rem;
      font-weight: 600;
      overflow-wrap: anywhere;
    }

    .items-title {
      margin: 20px 0 8px;
      font-size: 1.2rem;
    }

    .table-wrap {
      overflow-x: auto;
    }

    .items-table {
      width: 100%;
      border-collapse: collapse;
      font-size: 0.88rem;
    }

    .items-table th,
    .items-table td {
      padding: 10px 8px;
      border-bottom: 1px solid rgba(51, 106, 41, 0.2);
      text-align: left;
    }

    .items-table th:first-child,
    .items-table td:first-child {
      padding-left: 0;
    }

    .items-table th:last-child,
    .items-table td:last-child {
      padding-right: 0;
      text-align: right;
      white-space: nowrap;
    }

    .items-table th {
      color: rgba(51, 106, 41, 0.8);
      font-size: 0.78rem;
    }

    .item-price {
      color: rgba(51, 106, 41, 0.72);
      font-size: 0.78rem;
    }

    .items-table .total-row td {
      border-bottom: 0;
      font-weight: 700;
    }

    .payment-panel h2 {
      margin: 0 0 5px;
      font-size: 1.55rem;
    }

    .panel-description {
      margin: 0 0 18px;
      color: rgba(51, 106, 41, 0.8);
      font-size: 0.88rem;
    }

    .payment-methods {
      display: grid;
      grid-template-columns: repeat(2, minmax(0, 1fr));
      gap: 10px;
      margin-bottom: 14px;
    }

    .payment-method {
      position: relative;
      display: flex;
      min-height: 48px;
      align-items: center;
      padding: 10px 14px;
      border: 2px solid rgba(51, 106, 41, 0.28);
      border-radius: 14px;
      background: var(--white-soft);
      cursor: pointer;
      font-weight: 700;
    }

    .payment-method input {
      position: absolute;
      width: 1px;
      height: 1px;
      opacity: 0;
    }

    .payment-method:has(input:checked) {
      border-color: var(--primary-green);
      box-shadow: inset 0 0 0 1px var(--primary-green);
    }

    .payment-method:has(input:focus-visible) {
      outline: 2px solid var(--dark-green);
      outline-offset: 2px;
    }

    .field {
      margin-top: 14px;
    }

    .field label {
      display: block;
      margin-bottom: 5px;
      font-size: 0.86rem;
      font-weight: 700;
    }

    .field input {
      width: 100%;
      min-height: 46px;
      padding: 10px 13px;
      border: 2px solid rgba(51, 106, 41, 0.35);
      border-radius: 14px;
      background: var(--white-soft);
      color: var(--dark-green);
      font: inherit;
    }

    .field input:focus {
      outline: 2px solid var(--dark-green);
      outline-offset: 2px;
    }

    .error-message {
      margin: 5px 0 0;
      color: #9c2828;
      font-size: 0.82rem;
      font-weight: 600;
    }

    .button {
      display: inline-flex;
      min-height: 46px;
      align-items: center;
      justify-content: center;
      padding: 10px 18px;
      border: 2px solid transparent;
      border-radius: 999px;
      font: inherit;
      font-size: 0.9rem;
      font-weight: 700;
      text-align: center;
      text-decoration: none;
      cursor: pointer;
      transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .button:hover {
      transform: translateY(-2px);
    }

    .button-primary {
      width: 100%;
      margin-top: 18px;
      background: var(--primary-green);
      box-shadow: 0 4px 0 rgba(51, 106, 41, 0.2);
      color: var(--white-soft);
    }

    .button-primary:hover {
      background: var(--dark-green);
    }

    .button-danger {
      width: 100%;
      border-color: #a44c41;
      background: var(--white-soft);
      color: #87392f;
    }

    .button-danger:hover {
      background: #fde4df;
    }

    .note {
      margin: 12px 0 0;
      color: rgba(51, 106, 41, 0.8);
      font-size: 0.8rem;
    }

    .cancel-form {
      margin-top: 18px;
      padding-top: 16px;
      border-top: 1px solid rgba(51, 106, 41, 0.22);
    }

    .cancel-hint {
      margin: 0 0 10px;
      color: rgba(51, 106, 41, 0.78);
      font-size: 0.82rem;
    }

    .alert {
      margin-bottom: 18px;
      padding: 12px 15px;
      border: 1px solid;
      border-radius: 14px;
      font-size: 0.9rem;
      font-weight: 600;
    }

    .alert-success {
      border-color: #8daf51;
      background: #eaf3c9;
      color: var(--dark-green);
    }

    .alert-error {
      border-color: #d89083;
      background: #fde4df;
      color: #87392f;
    }

    .alert-error ul {
      margin: 0;
      padding-left: 20px;
    }

    .receipt-list {
      display: grid;
      gap: 12px;
      margin: 18px 0 0;
    }

    .receipt-list div {
      display: grid;
      gap: 2px;
    }

    .receipt-list dt {
      color: rgba(51, 106, 41, 0.75);
      font-size: 0.82rem;
    }

    .receipt-list dd {
      margin: 0;
      font-weight: 700;
      overflow-wrap: anywhere;
    }

    .cancelled-message {
      margin: 0;
      color: rgba(51, 106, 41, 0.85);
    }

    .back-link {
      display: inline-flex;
      margin-top: 18px;
      color: var(--dark-green);
      font-weight: 700;
      text-underline-offset: 4px;
    }

    @media (max-width: 760px) {
      .checkout-grid {
        grid-template-columns: 1fr;
      }

      .checkout-container {
        padding-top: 24px;
      }
    }

    @media (max-width: 520px) {
      .navbar {
        min-height: 70px;
        padding: 12px 16px;
      }

      .brand {
        font-size: 1.55rem;
      }

      .nav-links {
        gap: 12px;
      }

      .nav-links a {
        font-size: 0.8rem;
      }

      .checkout-container {
        padding: 20px 14px 36px;
      }

      .checkout-heading {
        align-items: flex-start;
        flex-direction: column;
      }

      .panel {
        padding: 20px 16px;
        border-radius: 22px;
      }

      .panel-heading {
        flex-direction: column;
      }

      .order-meta {
        grid-template-columns: 90px minmax(0, 1fr);
        gap: 8px 10px;
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Navigasi checkout">
      <a class="brand" href="{{ route('home') }}">
        <span class="brand-emoji" aria-hidden="true">🍰</span>
        <span>BookCat</span>
      </a>
      <div class="nav-links">
        <a href="{{ route('home') }}">Beranda</a>
        <a href="{{ route('catalog.index') }}">Katalog Menu</a>
      </div>
    </nav>
  </header>

  <main class="checkout-container">
    <div class="checkout-heading">
      <div>
        <p class="eyebrow">Pesanan BookCat</p>
        <h1>Checkout</h1>
      </div>
      <span class="status-badge status-{{ $order->status }}">
        @if ($order->status === 'paid')
          Lunas
        @elseif ($order->status === 'cancelled')
          Dibatalkan
        @else
          Menunggu pembayaran
        @endif
      </span>
    </div>

    @if (session('success'))
      <div class="alert alert-success" role="status">{{ session('success') }}</div>
    @endif

    @if (session('error'))
      <div class="alert alert-error" role="alert">{{ session('error') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-error" role="alert">
        <ul>
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="checkout-grid">
      <section class="panel" aria-labelledby="summary-title">
        <div class="panel-heading">
          <h2 id="summary-title">Ringkasan Pesanan</h2>
          <span class="order-code">{{ $order->order_code }}</span>
        </div>

        <dl class="order-meta">
          <dt>Status</dt>
          <dd>
            @if ($order->status === 'paid')
              Lunas
            @elseif ($order->status === 'cancelled')
              Dibatalkan
            @else
              Menunggu pembayaran
            @endif
          </dd>
          <dt>Jadwal pengiriman</dt>
          <dd>{{ $order->delivery_date->translatedFormat('l, d F Y') }}, {{ $order->time_slot }}</dd>
          <dt>Telepon</dt>
          <dd>{{ $order->phone }}</dd>
          <dt>Alamat</dt>
          <dd>{{ $order->address }}</dd>
        </dl>

        <h3 class="items-title">Menu Pesanan</h3>
        <div class="table-wrap">
          <table class="items-table">
            <thead>
              <tr>
                <th>Menu</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              @foreach ($order->details as $detail)
                <tr>
                  <td>
                    {{ $detail->menu->nama_menu }}<br>
                    <span class="item-price">Rp {{ number_format($detail->price, 0, ',', '.') }} / item</span>
                  </td>
                  <td>{{ $detail->quantity }}</td>
                  <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                </tr>
              @endforeach
              <tr class="total-row">
                <td colspan="2">Total</td>
                <td>Rp {{ number_format($order->total_price, 0, ',', '.') }}</td>
              </tr>
            </tbody>
          </table>
        </div>
      </section>

      <section class="panel payment-panel" aria-labelledby="payment-title">
        @if ($order->status === 'pending')
          <h2 id="payment-title">Pembayaran</h2>
          <p class="panel-description">Pilih e-wallet untuk menyelesaikan pesananmu.</p>

          <form method="POST" action="{{ route('checkout.pay', $order) }}">
            @csrf
            <div class="payment-methods">
              <label class="payment-method">
                <input type="radio" name="payment_method" value="dana" @checked(old('payment_method', 'dana') === 'dana')>
                <span>DANA</span>
              </label>
              <label class="payment-method">
                <input type="radio" name="payment_method" value="gopay" @checked(old('payment_method') === 'gopay')>
                <span>GoPay</span>
              </label>
            </div>
            @error('payment_method')<p class="error-message">{{ $message }}</p>@enderror

            <div class="field">
              <label for="wallet-phone">Nomor e-wallet</label>
              <input
                class="form-control"
                id="wallet-phone"
                name="wallet_phone"
                type="tel"
                value="{{ old('wallet_phone', $order->phone) }}"
                autocomplete="tel"
                required
              >
              @error('wallet_phone')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <div class="field">
              <label for="pin">PIN (6 digit)</label>
              <input
                class="form-control"
                id="pin"
                name="pin"
                type="password"
                inputmode="numeric"
                minlength="6"
                maxlength="6"
                autocomplete="off"
                required
              >
              @error('pin')<p class="error-message">{{ $message }}</p>@enderror
            </div>

            <button class="button button-primary" type="submit">
              Bayar Rp {{ number_format($order->total_price, 0, ',', '.') }}
            </button>
            <p class="note">
              Ini simulasi pembayaran untuk keperluan tugas; tidak ada uang yang diproses.
              PIN 000000 mensimulasikan pembayaran gagal.
            </p>
          </form>

          <form
            class="cancel-form"
            method="POST"
            action="{{ route('checkout.cancel', $order) }}"
            onsubmit="return confirm('Yakin ingin membatalkan pesanan ini?')"
          >
            @csrf
            <p class="cancel-hint">Belum ingin melanjutkan? Pesanan yang belum dibayar bisa dibatalkan.</p>
            <button class="button button-danger" type="submit">Batalkan Pesanan</button>
          </form>
        @elseif ($order->status === 'paid')
          <h2 id="payment-title">Pembayaran Diterima</h2>
          <p class="panel-description">Pembayaran untuk pesanan ini sudah berhasil.</p>
          <dl class="receipt-list">
            <div>
              <dt>Metode</dt>
              <dd>{{ strtoupper($order->payment_method) }}</dd>
            </div>
            <div>
              <dt>Referensi</dt>
              <dd>{{ $order->payment_reference }}</dd>
            </div>
            <div>
              <dt>Waktu pembayaran</dt>
              <dd>{{ $order->paid_at->format('d/m/Y H:i') }}</dd>
            </div>
          </dl>
        @else
          <h2 id="payment-title">Pesanan Dibatalkan</h2>
          <p class="cancelled-message">Pesanan ini sudah dibatalkan dan tidak akan diproses.</p>
          <a class="back-link" href="{{ route('catalog.index') }}">Kembali ke katalog menu</a>
        @endif
      </section>
    </div>
  </main>
</body>
</html>
