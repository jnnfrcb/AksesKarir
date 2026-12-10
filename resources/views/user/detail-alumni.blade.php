<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Kisah Alumni'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => ''])
  <main class="page">
    <article class="article narrow">
      <header class="center">
        <h1 class="title">{{ $alumni->nama }}</h1>
        <p class="text">Bekerja di {{ $alumni->perusahaan }} sebagai {{ $alumni->posisi }}</p>
      </header>
      <div class="placeholder-img" role="img" aria-label="Foto alumni"></div>
      @foreach (preg_split('/\R{2,}/', trim($alumni->kisah)) as $paragraf)
      <p>{{ $paragraf }}</p>
      @endforeach
    </article>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>