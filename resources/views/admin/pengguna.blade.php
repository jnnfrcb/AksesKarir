<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head', ['judul' => 'Pengguna'])
</head>
<body>
  @include('partials.topbar-admin')
  <main class="page">
    <div class="stack-lg">
      <h1 class="title">Pengguna Terdaftar</h1>
      <div class="stack grid-2">
        @forelse ($daftar as $u)
        <article class="card stack">
          <h2 class="subtitle">{{ $u->nama }}</h2>
          <p class="text-small">{{ $u->email }}<br>{{ $u->nim }} {{ $u->prodi }}</p>
        </article>
        @empty
        <p class="empty">Belum ada pengguna.</p>
        @endforelse
      </div>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
