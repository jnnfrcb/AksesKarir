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
        <h1 class="title">Tips Wawancara Mudah</h1>
        <p class="text">Deskripsi singkat</p>
      </header>
      <div class="placeholder-img" role="img" aria-label="Ilustrasi tips"></div>
      <p>Lorem ipsum dolor sit amet, consectetur adipiscing elit. Integer auctor mattis diam eu tempor. Sed a odio
        interdum, facilisis nunc sed, feugiat augue. Suspendisse orci dui, porta et egestas in, euismod nec mi. Donec at
        odio efficitur nunc tincidunt convallis. Sed fringilla magna vel mollis pellentesque. Suspendisse at risus
        auctor, posuere turpis eget, vestibulum ex. Morbi auctor pulvinar dolor.</p>
      <p>Proin leo justo, tempor ut vehicula eu, egestas eu arcu. In semper scelerisque augue non iaculis. Vivamus
        bibendum est ac quam consequat elementum consequat non sem. Nam hendrerit elementum libero in dictum. Cras
        dictum tortor sodales aliquam faucibus. Sed rutrum, sem vel lacinia venenatis, lacus justo suscipit turpis, in
        vestibulum dui felis at nulla.</p>
      <a class="btn btn--auto" href="{{ route('tips') }}" style="align-self:flex-start">Kembali</a>
    </article>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>