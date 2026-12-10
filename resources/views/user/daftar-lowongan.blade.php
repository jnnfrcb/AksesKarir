<!DOCTYPE html>
<html lang="id">
<head>
  @include('partials.head', ['judul' => 'Daftar Lowongan'])
</head>
<body>
  @include('partials.topbar-user', ['aktif' => 'lowongan'])
  <main class="page">
    <div class="stack-lg narrow">
      <header>
        <h1 class="title">Daftar {{ $lowongan->posisi }}</h1>
        <p class="text">{{ $lowongan->perusahaan }} - {{ $lowongan->kota }}</p>
      </header>
      <form class="stack" method="POST" action="{{ route('pendaftaran.simpan', $lowongan) }}">
        @csrf
        <div class="field"><label for="nama">Nama</label><input class="input" id="nama" name="nama" type="text" value="{{ old('nama', $user->nama) }}" required></div>
        <div class="field"><label for="email">Email</label><input class="input" id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required></div>
        <div class="field"><label for="no_telp">No. telepon</label><input class="input" id="no_telp" name="no_telp" type="tel" value="{{ old('no_telp', $user->no_telp) }}" required></div>
        <div class="field"><label for="pesan">Pesan untuk perusahaan (opsional)</label><textarea class="textarea" id="pesan" name="pesan">{{ old('pesan') }}</textarea></div>
        <button class="btn" type="submit">Kirim Pendaftaran</button>
      </form>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
