<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head', ['judul' => 'Admin'])
</head>
<body>
  @include('partials.topbar-admin')
  <main class="page">
    <div class="stack-lg">
      <h1 class="title">Dashboard Admin</h1>
      <div class="stack grid-2">
        @foreach ($jumlah as $nama => [$total, $url])
        <a class="card card--20 card--link" href="{{ $url }}"><span class="subtitle">{{ $nama }}</span><span class="count">{{ $total }}</span></a>
        @endforeach
      </div>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
