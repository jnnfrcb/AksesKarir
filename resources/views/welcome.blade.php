<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Beranda'])
</head>

<body class="landing-page">
  @include('partials.topbar-guest', ['aktif' => 'beranda'])
  <main class="page">
    <div class="landing stack-lg">
      <section class="hero">
        <div class="stack">
          <span class="badge badge--teal">100% Lowongan Kerja Terverifikasi Inklusif</span>
          <h1>Karir Impian Terbuka untuk Semua Kemampuan</h1>
          <p>Temukan lowongan kerja inklusif, ramah disabilitas, dan transparan dalam fasilitas aksesibilitas kerja.</p>
          <ul class="check-list">
            <li>Gratis 100%</li>
            <li>Akses Screen-Reader</li>
          </ul>
        </div>
        <div class="placeholder-img" role="img" aria-label="Ilustrasi karir inklusif"></div>
      </section>

      <section class="grid-2">
        <article class="card card--20 stack">
          <span class="icon-box" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round">
              <path d="M4 6h16M7 12h10M10 18h4" />
            </svg></span>
          <h2 class="subtitle">Filter Aksesibilitas</h2>
          <p class="text">Cari lowongan sesuai kebutuhan ragam disabilitas Anda.</p>
          <div class="chips"><span class="chip">Kerja Remote</span><span class="chip">Bebas Hambatan Fisik</span></div>
        </article>
        <article class="card card--20 stack">
          <span class="icon-box" aria-hidden="true"><svg width="20" height="20" viewBox="0 0 24 24" fill="none"
              stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
              <path d="M3 9l9-5 9 5-9 5-9-5z" />
              <path d="M7 11.500V16c0 1 2.200 2.500 5 2.500s5-1.500 5-2.500v-4.500" />
            </svg></span>
          <h2 class="subtitle">Pendampingan &amp; Pelatihan</h2>
          <p class="text">Bimbingan persiapan wawancara yang ramah disabilitas, pelatihan pembuatan CV/resume
            terstandar, dan sesi konsultasi karir 1 on 1 cuma-cuma.</p>
          <ul class="check-list">
            <li>Mentor profesional bersertifikat</li>
          </ul>
        </article>
        <article class="card card--20 card--tint stack span-4">
          <h2 class="subtitle">Mulai Langkah Karirmu Hari Ini</h2>
          <p class="text text-black">Buat akun dalam 2 menit. Kami siap mendampingi setiap tahapan pencarian kerja yang
            sesuai dengan potensi terbaikmu.</p>
          <a class="btn" href="{{ route('register') }}">Daftar Sekarang (Gratis)</a>
          <div class="card card--20 stack">
            <h3 class="subtitle">Butuh Bantuan Pendaftaran?</h3>
            <p class="text-small">Hubungi tim pendamping kami via pesan singkat atau rekaman suara (Voice Note):</p>
            <div class="btn-row">
              <a class="btn btn--small" href="https://wa.me/" target="_blank" rel="noopener">WhatsApp Chat</a>
              <a class="btn btn--small" href="https://wa.me/" target="_blank" rel="noopener">Bantuan Suara</a>
            </div>
          </div>
        </article>
      </section>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>