<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Detail Tips'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => ''])
  <main class="page">
    <article class="article narrow">
      <header class="center">
        <h1 class="title">{{ $tip->judul }}</h1>
        <p class="text">{{ $tip->deskripsi }}</p>
      </header>
      <div class="placeholder-img" role="img" aria-label="Ilustrasi tips"></div>
      @foreach (preg_split('/\R{2,}/', trim($tip->isi)) as $paragraf)
      <p>{{ $paragraf }}</p>
      @endforeach
      <a class="btn btn--auto" href="{{ route('tips') }}" style="align-self:flex-start">Kembali</a>
    </article>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>