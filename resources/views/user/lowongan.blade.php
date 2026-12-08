<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Lowongan'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => 'lowongan'])
  <main class="page">
    <div class="stack-lg" data-list>
      <h1 class="title">Lowongan Pekerjaan &amp; Magang</h1>
      <div class="search"><label class="sr-only" for="cari">Cari posisi</label><svg width="18" height="18"
          viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
          aria-hidden="true">
          <circle cx="11" cy="11" r="7" />
          <path d="M20 20l-4-4" />
        </svg><input class="input" id="cari" type="search" placeholder="Cari posisi" data-search></div>
      <div class="chips" role="group" aria-label="Filter jenis lowongan">
        <button class="chip is-active" type="button" data-filter="semua" aria-pressed="true">Semua</button>
        <button class="chip" type="button" data-filter="pekerjaan" aria-pressed="false">Pekerjaan</button>
        <button class="chip" type="button" data-filter="magang" aria-pressed="false">Magang</button>
      </div>
      <div class="stack grid-2">
        <article class="job-card" data-type="pekerjaan">
          <h3 class="position">Desainer Grafis</h3>
          <p class="meta">PT Kreasi Inklusif - Jakarta</p>
          <div class="tags"><span class="tag">Ramah Tunarungu</span><span class="tag">Menarik</span></div>
          <a class="btn btn--small" href="{{ route('lowongan.detail') }}">Lihat Detail</a>
        </article>
        <article class="job-card" data-type="magang">
          <h3 class="position">UI/UX Designer Intern</h3>
          <p class="meta">PT Aksara Digital - Bandung</p>
          <div class="tags"><span class="tag">Remote</span><span class="tag">Menarik</span></div>
          <a class="btn btn--small" href="{{ route('lowongan.detail') }}">Lihat Detail</a>
        </article>
        <article class="job-card" data-type="pekerjaan">
          <h3 class="position">Front-End Developer</h3>
          <p class="meta">PT Teknologi Setara - Surabaya</p>
          <div class="tags"><span class="tag">Akses Screen-Reader</span><span class="tag">Menarik</span></div>
          <a class="btn btn--small" href="{{ route('lowongan.detail') }}">Lihat Detail</a>
        </article>
        <article class="job-card" data-type="magang">
          <h3 class="position">Quality Assurance Intern</h3>
          <p class="meta">PT Inovasi Mandiri - Malang</p>
          <div class="tags"><span class="tag">Remote</span><span class="tag">Menarik</span></div>
          <a class="btn btn--small" href="{{ route('lowongan.detail') }}">Lihat Detail</a>
        </article>
      </div>
      <p class="empty is-hidden" data-empty>Lowongan tidak ditemukan. Coba kata kunci lain.</p>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>