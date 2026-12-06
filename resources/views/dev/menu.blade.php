<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Menu (halaman uji) · BookCat</title>
  <style>
    body{margin:0;font-family:system-ui,sans-serif;background:#f6f8fb;color:#1f2a44}
    main{max-width:720px;margin:0 auto;padding:24px 16px}
    li{list-style:none;display:flex;justify-content:space-between;align-items:center;gap:12px;background:#fff;border:1px solid #e3e7ee;border-radius:10px;padding:14px 16px;margin-bottom:10px}
    ul{padding:0} small{color:#5b6577}
    button{padding:8px 14px;border-radius:8px;border:0;background:#0f766e;color:#fff;font:inherit;font-weight:600;cursor:pointer}
  </style>
</head>
<body>
<main>
  <h1>Menu</h1>
  <p><small>Halaman uji lokal. Ganti dengan halaman menu tim jika sudah ada.</small></p>
  <ul>
  @foreach ($menus as $menu)
    <li>
      <div><strong>{{ $menu->nama_menu }}</strong><br><small>Rp {{ number_format($menu->harga, 0, ',', '.') }}</small></div>
      <button type="button" data-order-open
              data-menu-id="{{ $menu->id_menu }}" data-menu-name="{{ $menu->nama_menu }}" data-menu-price="{{ $menu->harga }}">Pesan</button>
    </li>
  @endforeach
  </ul>
</main>
@include('partials.order-modal')
</body>
</html>
