<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Katalog Lengkap — BookCat</title>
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
      --shadow-hover: 0 18px 34px rgba(51, 106, 41, 0.28);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Plus Jakarta Sans', sans-serif;
      background-color: var(--bg-canvas);
      color: var(--dark-green);
      line-height: 1.6;
    }

    header {
      position: sticky;
      top: 0;
      z-index: 100;
      background-color: rgba(234, 239, 157, 0.94);
      backdrop-filter: blur(10px);
      border-bottom: 2px solid rgba(51, 106, 41, 0.12);
    }

    .navbar {
      max-width: 1140px;
      margin: 0 auto;
      padding: 16px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
    }

    .logo {
      font-family: 'Fredoka', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      color: var(--dark-green);
      text-decoration: none;
    }

    .nav-links {
      list-style: none;
      display: flex;
      align-items: center;
      gap: 20px;
    }

    .nav-links a {
      text-decoration: none;
      color: var(--dark-green);
      font-weight: 700;
      font-size: 0.95rem;
    }

    .btn {
      display: inline-flex;
      align-items: center;
      justify-content: center;
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-weight: 700;
      font-size: 0.9rem;
      border: none;
      border-radius: 999px;
      padding: 10px 20px;
      cursor: pointer;
      text-decoration: none;
      transition: transform 0.2s ease, background-color 0.2s ease;
    }

    .btn:hover { transform: translateY(-2px); }

    .btn-primary {
      background-color: var(--primary-green);
      color: var(--white-soft);
    }

    .btn-primary:hover { background-color: var(--dark-green); }

    .container {
      max-width: 1140px;
      margin: 28px auto 60px;
      padding: 0 20px;
    }

    .catalog-box {
      background-color: var(--card-container);
      border: 2px solid rgba(51, 106, 41, 0.25);
      border-radius: 26px;
      padding: 32px;
      box-shadow: var(--shadow-soft);
    }

    .catalog-top {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: center;
      gap: 16px;
      margin-bottom: 24px;
    }

    .catalog-top h1 {
      font-family: 'Fredoka', sans-serif;
      font-size: 2.1rem;
      color: var(--dark-green);
    }

    .filter-form {
      display: flex;
      flex-wrap: wrap;
      align-items: center;
      gap: 10px;
    }

    .filter-input {
      padding: 9px 14px;
      border-radius: 999px;
      border: 2px solid var(--primary-green);
      background-color: var(--white-soft);
      font-family: inherit;
      font-size: 0.9rem;
      color: var(--dark-green);
      outline: none;
    }

    .filter-check {
      display: inline-flex;
      align-items: center;
      gap: 6px;
      background-color: var(--white-soft);
      border: 2px solid var(--primary-green);
      border-radius: 999px;
      padding: 8px 14px;
      font-size: 0.88rem;
      font-weight: 700;
    }

    .cards-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 24px;
    }

    .cake-card {
      background-color: var(--card-item);
      border: 2px solid var(--primary-green);
      border-radius: 20px;
      padding: 18px;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }

    .cake-card:hover {
      transform: translateY(-6px);
      box-shadow: var(--shadow-hover);
    }

    .card-img-box {
      width: 100%;
      height: 165px;
      background-color: #DCDCDC;
      border-radius: 14px;
      overflow: hidden;
      margin-bottom: 14px;
    }

    .card-img-box img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .cake-name {
      font-family: 'Fredoka', sans-serif;
      font-size: 1.25rem;
      color: var(--dark-green);
      margin-bottom: 4px;
    }

    .badge-rec {
      display: inline-block;
      font-size: 0.75rem;
      font-weight: 700;
      background-color: var(--bg-canvas);
      color: var(--dark-green);
      padding: 2px 10px;
      border-radius: 999px;
      margin-bottom: 8px;
    }

    .cake-desc {
      font-size: 0.85rem;
      color: var(--white-soft);
      margin-bottom: 10px;
      min-height: 38px;
    }

    .cake-price {
      font-weight: 700;
      font-size: 1.1rem;
      color: var(--dark-green);
      background-color: rgba(234, 239, 157, 0.65);
      padding: 4px 16px;
      border-radius: 999px;
      margin-bottom: 14px;
    }

    @media (max-width: 900px) {
      .cards-grid { grid-template-columns: repeat(2, 1fr); }
    }

    @media (max-width: 640px) {
      .cards-grid { grid-template-columns: 1fr; }
      .catalog-box { padding: 22px 16px; }
    }
  </style>
</head>
<body>
  <header>
    <nav class="navbar">
      <a href="{{ route('home') }}" class="logo">🍰 BookCat</a>
      <ul class="nav-links">
        <li><a href="{{ route('home') }}">Beranda</a></li>
        <li><a href="{{ route('catalog.index') }}">Katalog Menu</a></li>
      </ul>
    </nav>
  </header>

  <main class="container">
    <section class="catalog-box">
      <div class="catalog-top">
        <div>
          <h1>Katalog Lengkap Menu</h1>
          <p style="font-size: 0.92rem; font-weight: 600;">Semua pilihan menu catering &amp; kue yang tersedia.</p>
        </div>

        <form action="{{ route('catalog.index') }}" method="GET" class="filter-form">
          <input
            type="text"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari nama atau deskripsi..."
            class="filter-input"
          />
          <label class="filter-check">
            <input
              type="checkbox"
              name="recommended"
              value="1"
              @checked(request('recommended'))
            />
            <span>Rekomendasi saja</span>
          </label>
          <button type="submit" class="btn btn-primary">Filter</button>
          @if (request()->hasAny(['search', 'recommended']))
            <a href="{{ route('catalog.index') }}" class="btn" style="background: var(--white-soft); color: var(--dark-green);">
              Reset
            </a>
          @endif
        </form>
      </div>

      <div class="cards-grid">
        @forelse ($menus as $menu)
          @php
            $imgSrc = $menu->foto_menu
              ? (\Illuminate\Support\Str::startsWith($menu->foto_menu, ['http://', 'https://']) ? $menu->foto_menu : asset('storage/' . $menu->foto_menu))
              : 'https://images.unsplash.com/photo-1582716401301-b2407dc7563d?auto=format&fit=crop&w=600&q=80';
          @endphp
          <article class="cake-card">
            <div class="card-img-box">
              <img src="{{ $imgSrc }}" alt="{{ $menu->nama_menu }}" />
            </div>
            <h2 class="cake-name">{{ $menu->nama_menu }}</h2>
            @if ($menu->is_recommended)
              <span class="badge-rec">Rekomendasi</span>
            @endif
            <p class="cake-desc">{{ $menu->deskripsi }}</p>
            <div class="cake-price">Rp {{ number_format($menu->harga, 0, ',', '.') }}</div>
            <button
              type="button"
              class="btn btn-primary btn-select-menu"
              style="width: 100%;"
              data-menu-id="{{ $menu->id_menu }}"
              data-menu-name="{{ $menu->nama_menu }}"
              data-menu-price="{{ $menu->harga }}"
            >
              Pesan Menu Ini
            </button>
          </article>
        @empty
          <p style="grid-column: 1 / -1; text-align: center; font-weight: 600; padding: 24px 0;">
            Menu tidak ditemukan.
          </p>
        @endforelse
      </div>
    </section>
  </main>

  @include('partials.order-modal')
</body>
</html>