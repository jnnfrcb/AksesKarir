<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Beranda'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => 'beranda'])
  <main class="page">
    <div class="stack-lg">
      <section>
        <p class="text">Selamat datang,</p>
        <h1 class="title">{{ mb_strtoupper($user->nama) }}</h1>
      </section>
      <section class="stack grid-2">
        <a class="card card--20 card--link" href="{{ route('lowongan') }}">
          <span><span class="subtitle">Lowongan Pekerjaan</span><br><span class="text-small">Lihat informasi
              selengkapnya</span></span>
          <span class="tags" style="flex-wrap:nowrap;align-items:center"><span class="count">{{ $jumlahKerja }}</span><svg width="16"
              height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="M9 6l6 6-6 6" />
            </svg></span>
        </a>
        <a class="card card--20 card--link" href="{{ route('lowongan') }}">
          <span><span class="subtitle">Lowongan Magang</span><br><span class="text-small">Lihat informasi
              selengkapnya</span></span>
          <span class="tags" style="flex-wrap:nowrap;align-items:center"><span class="count">{{ $jumlahMagang }}</span><svg width="16"
              height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
              stroke-linejoin="round" aria-hidden="true">
              <path d="M9 6l6 6-6 6" />
            </svg></span>
        </a>
        <a class="card card--20 card--link" href="{{ route('alumni') }}">
          <span><span class="subtitle">Jejak Alumni</span><br><span class="text-small">Lihat informasi
              selengkapnya</span></span>
          <span class="tags" style="flex-wrap:nowrap;align-items:center"><svg width="16" height="16" viewBox="0 0 24 24"
              fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              aria-hidden="true">
              <path d="M9 6l6 6-6 6" />
            </svg></span>
        </a>
        <a class="card card--20 card--link" href="{{ route('tips') }}">
          <span><span class="subtitle">Tips Karir</span><br><span class="text-small">CV dan Wawancara</span></span>
          <span class="tags" style="flex-wrap:nowrap;align-items:center"><svg width="16" height="16" viewBox="0 0 24 24"
              fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
              aria-hidden="true">
              <path d="M9 6l6 6-6 6" />
            </svg></span>
        </a>
      </section>
      <section class="stack">
        <h2 class="subtitle">Lowongan Terbaru</h2>
        <div class="stack grid-2">
          @foreach ($daftar as $item)
          <article class="job-card">
            <h3 class="position">{{ $item->posisi }}</h3>
            <p class="meta">{{ $item->perusahaan }} - {{ $item->kota }}</p>
            <div class="tags">@foreach (array_filter(array_map('trim', explode(',', $item->tags))) as $tag)<span class="tag">{{ $tag }}</span>@endforeach</div>
            <a class="btn btn--small" href="{{ route('lowongan.detail', $item) }}">Lihat Detail</a>
          </article>
        @endforeach
        </div>
      </section>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>