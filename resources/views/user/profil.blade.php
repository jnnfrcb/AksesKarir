<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Profil'])
</head>

<body>
  @include('partials.topbar-user', ['aktif' => 'profil'])
  <main class="page">
    <div class="stack-lg narrow">
      <div class="avatar" aria-hidden="true">{{ $user->inisial() }}</div>
      <h1 class="title center">Profil Saya</h1>
      <form class="stack" method="POST" action="{{ route('profil.update') }}">
        @csrf
        <div class="field"><label for="nama"></label><input class="input" id="nama" name="nama" type="text"
            value="{{ old('nama', $user->nama ?: 'Nama Lengkap') }}" readonly></div>
        <div class="field"><label for="nim"></label><input class="input" id="nim" name="nim" type="text" value="{{ old('nim', $user->nim ?: 'NIM') }}" readonly>
        </div>
        <div class="field"><label for="prodi"></label><input class="input" id="prodi" name="prodi" type="text" value="{{ old('prodi', $user->prodi ?: 'Prodi') }}"
            readonly></div>
        <div class="field"><label for="angkatan"></label><input class="input" id="angkatan" name="angkatan" type="text"
            value="{{ old('angkatan', $user->angkatan ?: 'Angkatan') }}" readonly></div>
        <div class="field"><label for="email"></label><input class="input" id="email" name="email" type="text"
            value="{{ old('email', $user->email ?: 'email@mail.com') }}" readonly></div>
        <div class="field"><label for="telp"></label><input class="input" id="telp" name="no_telp" type="text"
            value="{{ old('no_telp', $user->no_telp ?: '08xxxxxxxxxx') }}" readonly></div>
        <div class="field"><label for="ragam"></label><input class="input" id="ragam" name="ragam_disabilitas" type="text"
            value="{{ old('ragam_disabilitas', $user->ragam_disabilitas ?: 'Ragam Disabilitas') }}" readonly></div>
        <button class="btn" type="button" id="edit">Edit Profil</button>
      </form>
    </div>
    <script>
      document.getElementById('edit').addEventListener('click', function () {
        var inputs = document.querySelectorAll('form .input');
        var editing = this.dataset.editing === '1';
        inputs.forEach(function (i) { i.readOnly = editing; });
        this.dataset.editing = editing ? '0' : '1';
        this.textContent = editing ? 'Edit Profil' : 'Simpan Profil';
        if (editing) this.form.submit();
        else inputs[0].focus();
      });
    </script>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>