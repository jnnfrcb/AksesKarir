<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head', ['judul' => 'Pendaftaran Sukses'])
</head>
<body>
  @include('partials.topbar-user', ['aktif' => 'lowongan'])
  <main class="page">
    <div class="stack-lg narrow center">
      <h1 class="title">Pendaftaran Sukses!</h1>
      <p class="text">Pendaftaran Anda untuk posisi {{ $lowongan->posisi }} di {{ $lowongan->perusahaan }} sudah kami terima.</p>
      <a class="btn" href="{{ route('lowongan') }}">Kembali ke Lowongan</a>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
