  <header class="topbar">
    <div class="topbar__bar">
      <a class="logo" href="{{ route('beranda') }}">AksesKarir</a>
      <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="menu" aria-label="Buka menu"><svg
          class="icon-open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M4 7h16M4 12h16M4 17h16" />
        </svg><svg class="icon-close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
          stroke-width="2" stroke-linecap="round" aria-hidden="true">
          <path d="M6 6l12 12M18 6L6 18" />
        </svg></button>
      <nav id="menu" class="menu" aria-label="Navigasi utama"><a href="{{ route('beranda') }}"{!! ($aktif ?? '') === 'beranda' ? ' aria-current="page"' : '' !!}>Beranda</a><a
          href="{{ route('lowongan') }}"{!! ($aktif ?? '') === 'lowongan' ? ' aria-current="page"' : '' !!}>Lowongan</a><a href="{{ route('alumni') }}"{!! ($aktif ?? '') === 'alumni' ? ' aria-current="page"' : '' !!}>Jejak Alumni</a><a href="{{ route('cv') }}"{!! ($aktif ?? '') === 'cv' ? ' aria-current="page"' : '' !!}
         >CV</a><a href="{{ route('profil') }}"{!! ($aktif ?? '') === 'profil' ? ' aria-current="page"' : '' !!}>Profil</a><a class="btn btn--auto" href="{{ route('home') }}"
          data-logout>Keluar</a></nav>
    </div>
  </header>
  <form id="logout-form" method="POST" action="{{ route('logout') }}" hidden>
    @csrf
  </form>
