<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="theme-color" content="#EAEF9D">
  <title>BookCat — Kue dan Menu Pilihan</title>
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
      --shadow-hover: 0 18px 34px rgba(51, 106, 41, 0.24);
    }

    * {
      box-sizing: border-box;
    }

    html {
      scroll-behavior: smooth;
      scroll-padding-top: 96px;
    }

    body {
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
      min-height: 82px;
      margin: 0 auto;
      padding: 14px 24px;
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 24px;
    }

    .brand {
      display: inline-flex;
      align-items: center;
      gap: 9px;
      color: var(--dark-green);
      font-family: 'Fredoka', sans-serif;
      font-size: 2rem;
      font-weight: 700;
      line-height: 1;
      text-decoration: none;
      white-space: nowrap;
    }

    .brand-emoji {
      font-family: 'Plus Jakarta Sans', sans-serif;
      font-size: 1.7rem;
    }

    .nav-links {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: clamp(12px, 2.2vw, 28px);
      margin: 0;
      padding: 0;
      list-style: none;
    }

    .nav-links a {
      color: var(--dark-green);
      font-size: 0.92rem;
      font-weight: 700;
      text-decoration: none;
      transition: color 0.2s ease;
    }

    .nav-links a:hover,
    .nav-links a:focus-visible {
      color: var(--primary-green);
      text-decoration: underline;
      text-underline-offset: 5px;
    }

    .account-actions {
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .account-name {
      max-width: 180px;
      overflow: hidden;
      color: var(--dark-green);
      font-size: 0.9rem;
      font-weight: 700;
      text-overflow: ellipsis;
      white-space: nowrap;
    }

    .logout-form {
      margin: 0;
    }

    .button {
      display: inline-flex;
      min-height: 46px;
      align-items: center;
      justify-content: center;
      padding: 10px 22px;
      border: 2px solid transparent;
      border-radius: 999px;
      background: var(--primary-green);
      box-shadow: 0 4px 0 rgba(51, 106, 41, 0.22);
      color: var(--white-soft);
      font: inherit;
      font-size: 0.9rem;
      font-weight: 700;
      text-align: center;
      text-decoration: none;
      transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
    }

    .button:hover {
      transform: translateY(-2px);
      background: var(--dark-green);
      box-shadow: 0 6px 0 rgba(51, 106, 41, 0.18);
    }

    .button-light {
      border-color: var(--dark-green);
      background: var(--bg-canvas);
      color: var(--dark-green);
    }

    .button-light:hover {
      background: var(--white-soft);
    }

    .page-container {
      width: min(1140px, 100%);
      margin: 0 auto;
      padding: 28px 20px 56px;
    }

    .about-section {
      display: grid;
      grid-template-columns: minmax(0, 1.15fr) minmax(250px, 0.85fr);
      align-items: center;
      gap: clamp(28px, 5vw, 64px);
      padding: clamp(30px, 5vw, 52px);
      border: 2px solid rgba(31, 77, 29, 0.45);
      border-radius: 28px;
      background: var(--dark-green);
      box-shadow: var(--shadow-soft);
      color: var(--bg-canvas);
    }

    .eyebrow {
      margin: 0 0 8px;
      color: var(--card-container);
      font-size: 0.82rem;
      font-weight: 700;
      letter-spacing: 0.12em;
      text-transform: uppercase;
    }

    .about-copy h1,
    .section-heading h2 {
      margin: 0;
      font-family: 'Fredoka', sans-serif;
      font-size: clamp(2.2rem, 5vw, 3.5rem);
      line-height: 1.1;
    }

    .about-copy h1 {
      color: var(--card-container);
    }

    .about-copy > p:not(.eyebrow) {
      max-width: 650px;
      margin: 18px 0 0;
      color: var(--white-soft);
      font-size: 1rem;
    }

    .highlights {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin: 22px 0 26px;
      padding: 0;
      list-style: none;
    }

    .highlights li {
      padding: 7px 13px;
      border: 1px solid rgba(234, 239, 157, 0.4);
      border-radius: 999px;
      color: var(--bg-canvas);
      font-size: 0.82rem;
      font-weight: 600;
    }

    .about-actions {
      display: flex;
      flex-wrap: wrap;
      gap: 12px;
    }

    .about-visual {
      min-height: 260px;
      display: grid;
      place-content: center;
      justify-items: center;
      padding: 24px;
      border: 2px solid rgba(193, 217, 92, 0.55);
      border-radius: 24px;
      background: rgba(255, 255, 255, 0.04);
      text-align: center;
    }

    .about-visual .cake-emoji {
      font-size: clamp(5rem, 12vw, 8rem);
      line-height: 1.2;
    }

    .about-visual p {
      margin: 12px 0 0;
      color: var(--card-container);
      font-weight: 700;
    }

    .recommended-section {
      position: relative;
      margin: -24px 24px 0;
      padding: 34px clamp(20px, 4vw, 42px) 36px;
      border: 2px solid rgba(51, 106, 41, 0.35);
      border-radius: 26px;
      background: var(--card-container);
    }

    .section-heading {
      margin-bottom: 22px;
    }

    .section-heading h2 {
      color: var(--dark-green);
      font-size: clamp(1.9rem, 4vw, 2.6rem);
    }

    .section-heading p {
      margin: 6px 0 0;
      color: var(--dark-green);
    }

    .menu-grid {
      display: grid;
      grid-template-columns: repeat(3, minmax(0, 1fr));
      gap: 22px;
    }

    .menu-card {
      display: flex;
      flex-direction: column;
      align-items: stretch;
      padding: 16px;
      border: 2px solid var(--primary-green);
      border-radius: 20px;
      background: var(--card-item);
      box-shadow: 0 5px 0 rgba(51, 106, 41, 0.16);
      text-align: center;
      transition: transform 0.25s ease, box-shadow 0.25s ease;
    }

    .menu-card:hover {
      transform: translateY(-5px);
      box-shadow: var(--shadow-hover);
    }

    .menu-image {
      width: 100%;
      height: 170px;
      display: grid;
      place-items: center;
      overflow: hidden;
      margin-bottom: 14px;
      border: 2px solid rgba(51, 106, 41, 0.2);
      border-radius: 15px;
      background: var(--white-soft);
    }

    .menu-image img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .menu-card h3 {
      margin: 0;
      color: var(--dark-green);
      font-family: 'Fredoka', sans-serif;
      font-size: 1.3rem;
    }

    .menu-description {
      flex: 1;
      margin: 6px 0 12px;
      color: var(--white-soft);
      font-size: 0.88rem;
    }

    .menu-price {
      align-self: center;
      margin: 0 0 14px;
      padding: 5px 15px;
      border-radius: 999px;
      background: rgba(234, 239, 157, 0.75);
      color: var(--dark-green);
      font-weight: 700;
    }

    .menu-card .button {
      width: 100%;
    }

    .empty-menus {
      grid-column: 1 / -1;
      margin: 0;
      padding: 28px;
      border-radius: 16px;
      background: rgba(249, 251, 231, 0.55);
      text-align: center;
    }

    .view-all {
      display: flex;
      justify-content: center;
      margin-top: 28px;
    }

    .contact-section {
      display: flex;
      align-items: center;
      justify-content: space-between;
      gap: 28px;
      margin-top: 48px;
      padding: 30px clamp(22px, 4vw, 42px);
      border: 2px solid rgba(31, 77, 29, 0.4);
      border-radius: 26px;
      background: var(--dark-green);
      color: var(--white-soft);
    }

    .contact-section h2 {
      margin: 0;
      color: var(--card-container);
      font-family: 'Fredoka', sans-serif;
      font-size: 1.7rem;
    }

    .contact-section p {
      max-width: 660px;
      margin: 7px 0 0;
    }

    .contact-section .contact-phone {
      margin-top: 12px;
      font-weight: 700;
    }

    .contact-phone a {
      color: var(--card-container);
      text-decoration: underline;
      text-underline-offset: 3px;
    }

    .contact-phone a:hover {
      color: var(--bg-canvas);
    }

    .site-footer {
      padding: 0 20px 26px;
      color: var(--dark-green);
      font-size: 0.86rem;
      text-align: center;
    }

    .site-footer p {
      margin: 0;
    }

    @media (max-width: 820px) {
      .navbar {
        flex-wrap: wrap;
        gap: 12px 20px;
      }

      .brand {
        font-size: 1.75rem;
      }

      .nav-links {
        flex: 1;
        gap: 14px;
      }

      .about-section {
        grid-template-columns: 1fr;
      }

      .about-visual {
        min-height: 200px;
      }

      .menu-grid {
        grid-template-columns: repeat(2, minmax(0, 1fr));
      }
    }

    @media (max-width: 560px) {
      html {
        scroll-padding-top: 132px;
      }

      .navbar {
        justify-content: center;
        padding: 12px 16px;
      }

      .brand {
        width: 100%;
        justify-content: center;
      }

      .nav-links {
        flex: 0 1 auto;
        justify-content: center;
        flex-wrap: wrap;
        gap: 8px 14px;
      }

      .nav-links a {
        font-size: 0.8rem;
      }

      .account-actions {
        width: 100%;
        justify-content: center;
      }

      .account-name {
        max-width: 145px;
        font-size: 0.8rem;
      }

      .login-link {
        min-height: 38px;
        padding: 7px 14px;
        font-size: 0.8rem;
      }

      .page-container {
        padding: 20px 14px 40px;
      }

      .about-section {
        padding: 26px 20px;
        border-radius: 22px;
      }

      .about-copy > p:not(.eyebrow) {
        font-size: 0.93rem;
      }

      .about-visual {
        min-height: 170px;
      }

      .recommended-section {
        margin: -14px 10px 0;
        padding: 28px 16px;
      }

      .menu-grid {
        grid-template-columns: 1fr;
        gap: 16px;
      }

      .menu-image {
        height: 190px;
      }

      .contact-section {
        align-items: flex-start;
        flex-direction: column;
        margin-top: 32px;
      }
    }

    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
      }
    }
  </style>
</head>
<body>
  <header class="site-header">
    <nav class="navbar" aria-label="Navigasi utama">
      <a class="brand" href="{{ route('home') }}" aria-label="BookCat, beranda">
        <span class="brand-emoji" aria-hidden="true">🍰</span>
        <span>BookCat</span>
      </a>

      <ul class="nav-links">
        <li><a href="#about">Tentang</a></li>
        <li><a href="#recommended">Rekomendasi</a></li>
        <li><a href="#contact">Kontak</a></li>
      </ul>

      @guest
        <a class="button login-link" href="{{ route('login') }}">Login</a>
      @else
        <div class="account-actions">
          <span class="account-name" title="{{ auth()->user()->name }}">Hai, {{ auth()->user()->name }}</span>
          <form class="logout-form" action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="button button-light login-link" type="submit">Keluar</button>
          </form>
        </div>
      @endguest
    </nav>
  </header>

  <main class="page-container" id="home">
    <section class="about-section" id="about" aria-labelledby="about-title">
      <div class="about-copy">
        <p class="eyebrow">Selamat datang di BookCat</p>
        <h1 id="about-title">Temukan menu favoritmu, mulai dari sini.</h1>
        <p>
          BookCat menghadirkan pilihan kue dan menu yang bisa kamu jelajahi dengan mudah.
          Lihat rekomendasi, temukan yang paling kamu suka, lalu lanjutkan ke katalog untuk
          melihat semua pilihan yang tersedia.
        </p>
        <ul class="highlights" aria-label="Keunggulan BookCat">
          <li>Pilihan menu beragam</li>
          <li>Rekomendasi pilihan</li>
          <li>Pemesanan praktis</li>
        </ul>
        <div class="about-actions">
          <a class="button button-light" href="{{ route('catalog.index') }}">Lihat Semua Menu</a>
          <a class="button" href="#recommended">Lihat Rekomendasi</a>
        </div>
      </div>

      <div class="about-visual" aria-label="Ilustrasi kue BookCat">
        <span class="cake-emoji" aria-hidden="true">🍰</span>
        <p>Teman manis untuk setiap momen</p>
      </div>
    </section>

    <section class="recommended-section" id="recommended" aria-labelledby="recommended-title">
      <div class="section-heading">
        <h2 id="recommended-title">Rekomendasi</h2>
        <p>Pilihan menu yang bisa jadi favorit barumu.</p>
      </div>

      <div class="menu-grid">
        @forelse ($recommendedMenus as $menu)
          <article class="menu-card">
            <div class="menu-image">
              <img
                src="{{ \App\Support\MenuImage::url($menu) }}"
                alt="{{ $menu->nama_menu }}"
                loading="lazy"
              >
            </div>
            <h3>{{ $menu->nama_menu }}</h3>
            <p class="menu-description">{{ $menu->deskripsi }}</p>
            <p class="menu-price">Rp {{ number_format((float) $menu->harga, 0, ',', '.') }}</p>
            <a class="button" href="{{ route('catalog.index') }}">Lihat di Katalog</a>
          </article>
        @empty
          <p class="empty-menus">Menu rekomendasi akan tampil di sini.</p>
        @endforelse
      </div>

      <div class="view-all">
        <a class="button" href="{{ route('catalog.index') }}">Lihat Semua Menu</a>
      </div>
    </section>

    <section class="contact-section" id="contact" aria-labelledby="contact-title">
      <div>
        <h2 id="contact-title">Sudah menemukan pilihanmu?</h2>
        <p>
          Jelajahi katalog BookCat untuk melihat semua menu yang tersedia dan mulai pesan
          pilihanmu.
        </p>
        <p class="contact-phone">
          WhatsApp Admin BookCat:
          <a href="https://wa.me/6285895893230" target="_blank" rel="noopener noreferrer">+62 858-9589-3230</a>
        </p>
      </div>
      <a class="button button-light" href="{{ route('catalog.index') }}">Buka Katalog</a>
    </section>
  </main>

  <footer class="site-footer">
    <p>&copy; {{ date('Y') }} BookCat</p>
  </footer>
</body>
</html>
