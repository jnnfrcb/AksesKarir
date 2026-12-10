<!DOCTYPE html>
<html lang="id">

<head>
  @include('partials.head', ['judul' => 'Daftar'])
</head>

<body class="auth">
  @include('partials.topbar-guest', ['aktif' => ''])
  <main class="page">
    <div class="auth__box narrow">
      <h1 class="auth__title">Buat akun baru Anda!</h1>
      <p class="auth__desc">Daftar sekarang dan nikmati kemudahan mengakses layanan kami.</p>
      <form class="stack" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="field"><label class="sr-only" for="nama">Nama</label><input class="input" id="nama" name="nama" value="{{ old(\'nama\') }}" type="text"
            placeholder="Masukkan nama" autocomplete="name" required></div>
        <div class="field"><label class="sr-only" for="telp">No. telepon</label><input class="input" id="telp" name="no_telp" value="{{ old(\'no_telp\') }}"
            type="tel" placeholder="Masukkan no. telepon" autocomplete="tel" required></div>
        <div class="field"><label class="sr-only" for="email">Email</label><input class="input" id="email" name="email" value="{{ old(\'email\') }}" type="email"
            placeholder="Masukkan email" autocomplete="email" required></div>
        <div class="field"><label class="sr-only" for="sandi">Kata sandi</label><input class="input" id="sandi" name="password"
            type="password" placeholder="Masukkan kata sandi" autocomplete="new-password" required></div>
        <button class="btn" type="submit">Daftar</button>
      </form>
      <div class="divider">atau</div>
      <div class="social"><a href="#" aria-label="Daftar dengan Google"><svg width="22" height="22" viewBox="0 0 24 24"
            aria-hidden="true">
            <path fill="#4285F4"
              d="M22 12.2c0-.7-.1-1.4-.2-2H12v3.9h5.600a4.800 4.800 0 0 1-2.100 3.100v2.600h3.400c2-1.800 3.100-4.500 3.100-7.600z" />
            <path fill="#34A853"
              d="M12 22.500c2.800 0 5.200-.9 6.900-2.500l-3.400-2.600c-.9.600-2.100 1-3.500 1-2.700 0-5-1.800-5.800-4.300H2.700v2.700A10.500 10.500 0 0 0 12 22.500z" />
            <path fill="#FBBC05" d="M6.200 14.100a6.300 6.300 0 0 1 0-4.200V7.200H2.700a10.500 10.500 0 0 0 0 9.600z" />
            <path fill="#EA4335"
              d="M12 5.600c1.500 0 2.900.5 4 1.600l3-3A10.500 10.500 0 0 0 2.700 7.200l3.500 2.700C7 7.400 9.300 5.600 12 5.600z" />
          </svg></a><a href="#" aria-label="Daftar dengan Facebook"><svg width="22" height="22" viewBox="0 0 24 24"
            aria-hidden="true">
            <path fill="#1877F2"
              d="M24 12a12 12 0 1 0-13.900 11.900v-8.400H7.100V12h3V9.400c0-3 1.800-4.700 4.500-4.700 1.300 0 2.700.2 2.700.2v3h-1.500c-1.500 0-2 .9-2 1.900V12h3.400l-.5 3.500h-2.800v8.400A12 12 0 0 0 24 12z" />
          </svg></a><a href="#" aria-label="Daftar dengan Apple"><svg width="22" height="22" viewBox="0 0 24 24"
            aria-hidden="true">
            <path fill="#000"
              d="M16.400 12.700c0-2.400 2-3.500 2.100-3.600-1.100-1.700-2.900-1.900-3.500-1.900-1.500-.2-2.900.9-3.700.9s-1.900-.9-3.200-.8c-1.600 0-3.100 1-4 2.400-1.700 3-.4 7.400 1.200 9.800.8 1.200 1.800 2.500 3 2.400 1.200 0 1.700-.8 3.100-.8s1.900.8 3.200.8 2.100-1.200 2.900-2.400c.9-1.300 1.300-2.700 1.300-2.700s-2.400-.9-2.400-3.600zM14 5.600c.7-.8 1.100-1.900 1-3-1 0-2.100.7-2.800 1.500-.6.700-1.200 1.800-1 2.900 1.100.1 2.100-.5 2.800-1.400z" />
          </svg></a></div>
      <p class="auth__switch">Sudah memiliki akun? <a href="{{ route('login') }}">Masuk</a></p>
    </div>
  </main>
  @include('partials.flash')
  <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>