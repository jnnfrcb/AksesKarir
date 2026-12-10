<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Buat CV'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => 'cv'])
  <main class="page">
    <div class="stack-lg narrow">
      <header>
        <h1 class="title">Buat CV Otomatis</h1>
        <p class="text">Data diambil dari profil Anda, lengkapi formulir lalu unduh CV.</p>
      </header>
      <form class="stack" onsubmit="event.preventDefault(); window.print();">
        <div class="field"><label for="ringkasan">Ringkasan diri</label><textarea class="textarea" id="ringkasan"
            placeholder="Tulis 2-3 kalimat tentang diri Anda"></textarea></div>
        <div class="field"><label for="pendidikan">Pendidikan</label><input class="input" id="pendidikan" type="text"
            value="{{ $user->prodi ?: 'Pendidikan Teknologi Informasi' }}"></div>
        <div class="field"><label for="keahlian">Keahlian</label><input class="input" id="keahlian" type="text"
            placeholder="Skill 1, skill 2"></div>
        <div class="field"><label for="pengalaman">Pengalaman</label><textarea class="textarea" id="pengalaman"
            placeholder="Masukkan pengalaman Anda"></textarea></div>
        <button class="btn" type="submit">Buat CV</button>
      </form>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>