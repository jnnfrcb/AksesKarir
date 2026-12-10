  <header class="topbar">
    <div class="topbar__bar">
      <a class="logo" href="{{ route('home') }}">AksesKarir</a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Buka menu"><svg
          class="icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" />
        </svg><svg class="icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18" />
        </svg></button>
      <nav id="menu" class="menu" aria-label="Navigasi utama"><a href="{{ route('home') }}"{!! ($aktif ?? '') === 'beranda' ? ' aria-current="page"' : '' !!}>Beranda</a><a
          href="{{ route('login') }}">Lowongan</a><a href="{{ route('login') }}">Jejak Alumni</a><a class="btn btn--auto"
          href="{{ route('login') }}">Masuk / Daftar</a></nav>
    </div>
  </header>
