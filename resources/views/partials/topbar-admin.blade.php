  <header class="topbar">
    <div class="topbar__bar">
      <a class="logo" href="{{ route('admin.dashboard') }}">AksesKarir</a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Buka menu"><svg
          class="icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" />
        </svg><svg class="icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18" />
        </svg></button>
      <nav id="menu" class="menu" aria-label="Navigasi utama"><a href="{{ route('admin.dashboard') }}">Dashboard</a><a href="{{ route('admin.index', 'lowongan') }}">Lowongan</a><a href="{{ route('admin.index', 'alumni') }}">Jejak Alumni</a><a href="{{ route('admin.index', 'tips') }}">Tips</a><a href="{{ route('admin.pengguna') }}">Pengguna</a><a class="btn btn--auto" href="{{ route('home') }}" data-logout>Keluar</a></nav>
    </div>
  </header>
  <form id="logout-form" method="POST" action="{{ route('logout') }}" hidden>
    @csrf
  </form>
