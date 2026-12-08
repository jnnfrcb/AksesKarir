<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Jejak Alumni'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => 'alumni'])
  <main class="page">
    <div class="stack-lg">
      <header>
        <h1 class="title">Jejak Alumni</h1>
        <p class="text">Lihat di mana alumni bekerja dan baca kisah mereka.</p>
      </header>
      <div class="stack grid-2">
        <article class="card stack">
          <div>
            <h2 class="subtitle">Rina Maharani</h2>
            <p class="text-small">Frontend Developer - PT Teknologi Setara &amp; Teknik Informatika - Angkatan 2018</p>
          </div>
          <a class="btn btn--small" href="{{ route('alumni.detail') }}">Baca Kisah</a>
        </article>
        <article class="card stack">
          <div>
            <h2 class="subtitle">Bagas Pratama</h2>
            <p class="text-small">Data Analyst - PT Data Inklusif &amp; Sistem Informasi - Angkatan 2017</p>
          </div>
          <a class="btn btn--small" href="{{ route('alumni.detail') }}">Baca Kisah</a>
        </article>
        <article class="card stack">
          <div>
            <h2 class="subtitle">Salsa Nur Aini</h2>
            <p class="text-small">UI/UX Designer - PT Aksara Digital &amp; Teknologi Informasi - Angkatan 2019</p>
          </div>
          <a class="btn btn--small" href="{{ route('alumni.detail') }}">Baca Kisah</a>
        </article>
      </div>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>