<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Detail Lowongan'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => ''])
  <main class="page">
    <article class="stack-lg narrow">
      <header>
        <h1 class="title">Desainer Grafis</h1>
        <p class="text">Bekerja di PT Kreasi Inklusif</p>
      </header>
      <div class="placeholder-img" role="img" aria-label="Foto lokasi kerja"></div>
      <section class="stack">
        <h2 class="subtitle">Kualifikasi:</h2>
        <ul class="req-list">
          <li>Pria/Wanita usia 20-30 tahun</li>
          <li>Memiliki ketertarikan di bidang desain</li>
          <li>Bersedia bekerja di tanggal merah</li>
          <li>Penempatan kerja di Jakarta</li>
        </ul>
      </section>
      <a class="btn" href="#">Daftar Sekarang</a>
    </article>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>