<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Tips Karir'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => ''])
  <main class="page">
    <div class="stack-lg" data-list>
      <h1 class="title">Tips Karir</h1>
      <div class="search"><label class="sr-only" for="cari">Cari informasi</label><svg width="18" height="18"
          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          aria-hidden="true">
          <circle cx="11" cy="11" r="7" />
          <path d="M20 20l-4-4" />
        </svg><input class="input" id="cari" type="search" placeholder="Cari informasi" data-search></div>
      <div class="chips" role="group" aria-label="Filter kategori tips">
        <button class="chip is-active" type="button" data-filter="semua" aria-pressed="true">Semua</button>
        <button class="chip" type="button" data-filter="cv" aria-pressed="false">CV</button>
        <button class="chip" type="button" data-filter="wawancara" aria-pressed="false">Wawancara</button>
        <button class="chip" type="button" data-filter="hak-kerja" aria-pressed="false">Hak Kerja</button>
      </div>
      <div class="stack grid-2">
        @foreach ($daftar as $item)
        <article class="card card--20 stack" data-type="{{ $item->kategori }}">
          <div>
            <h2 class="subtitle">{{ $item->judul }}</h2>
            <p class="text">{{ $item->deskripsi }}</p>
          </div>
          <a class="btn btn--small" href="{{ route('tips.detail', $item) }}">Lihat Detail</a>
        </article>
        @endforeach
      </div>
      <p class="empty is-hidden" data-empty>Tips tidak ditemukan. Coba kata kunci lain.</p>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>