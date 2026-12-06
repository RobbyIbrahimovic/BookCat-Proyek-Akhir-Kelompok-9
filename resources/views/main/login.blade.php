<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Login — BookCat</title>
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
      min-height: 100vh;
      display: flex;
      flex-direction: column;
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
      flex: 1;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 28px 20px 60px;
    }

    .login-box {
      width: 100%;
      max-width: 420px;
      background-color: var(--card-container);
      border: 2px solid rgba(51, 106, 41, 0.25);
      border-radius: 26px;
      padding: 32px;
      box-shadow: var(--shadow-soft);
    }

    .login-box h1 {
      font-family: 'Fredoka', sans-serif;
      font-size: 2.1rem;
      color: var(--dark-green);
      line-height: 1.2;
      text-align: center;
    }

    .login-box .subtitle {
      font-size: 0.92rem;
      font-weight: 600;
      margin-bottom: 8px;
    }

    label.f {
      display: block;
      font-size: 0.85rem;
      font-weight: 700;
      margin: 16px 0 6px;
    }

    .filter-input {
      width: 100%;
      padding: 10px 16px;
      border-radius: 999px;
      border: 2px solid var(--primary-green);
      background-color: var(--white-soft);
      font-family: inherit;
      font-size: 0.9rem;
      color: var(--dark-green);
      outline: none;
    }

    .filter-input:focus {
      box-shadow: 0 0 0 3px rgba(73, 132, 40, 0.3);
    }

    .err {
      color: #dc2626;
      font-size: 0.82rem;
      font-weight: 600;
      margin-top: 4px;
      padding-left: 8px;
    }

    .btn-submit {
      width: 100%;
      margin-top: 24px;
      padding: 12px 20px;
      font-size: 0.95rem;
    }

    @media (max-width: 640px) {
      .login-box { padding: 22px 16px; }
      .logo { font-size: 1.7rem; }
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
    <section class="login-box">
      <h1>Login</h1>
      <!-- <p class="subtitle">Masuk untuk melanjutkan ke BookCat.</p> -->

      <form action="{{ route('login') }}" method="POST">
        @csrf

        <label class="f" for="email">Email</label>
        <input
          type="email"
          id="email"
          name="email"
          value="{{ old('email') }}"
          class="filter-input"
          placeholder="nama@email.com"
          required
        />
        @error('email')
          <p class="err">{{ $message }}</p>
        @enderror

        <label class="f" for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="filter-input"
          placeholder="Masukkan password"
          required
        />
        @error('password')
          <p class="err">{{ $message }}</p>
        @enderror

        <button type="submit" class="btn btn-primary btn-submit">Login</button>
      </form>
    </section>
  </main>
</body>
</html>