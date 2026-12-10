<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head', ['judul' => 'Pendaftar'])
</head>
<body>
  @include('partials.topbar-admin')
  <main class="page">
    <div class="stack-lg">
      <h1 class="title">Pendaftar Lowongan</h1>
      <div class="stack grid-2">
        @forelse ($daftar as $p)
        <article class="card stack">
          <h2 class="subtitle">{{ $p->nama }}</h2>
          <p class="text-small">{{ $p->lowongan->posisi }} - {{ $p->lowongan->perusahaan }}<br>{{ $p->email }} | {{ $p->no_telp }}</p>
          <p class="text">{{ $p->pesan }}</p>
        </article>
        @empty
        <p class="empty">Belum ada pendaftar.</p>
        @endforelse
      </div>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
