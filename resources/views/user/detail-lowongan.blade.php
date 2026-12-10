
<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head', ['judul' => 'Detail Lowongan'])
</head>

<body>
    @include('partials.topbar-user', ['aktif' => ''])

    <main class="page">
        <article class="stack-lg narrow">
            <header>
                <h1 class="title">{{ $lowongan->posisi }}</h1>
                <p class="text">Bekerja di {{ $lowongan->perusahaan }}</p>
            </header>

            @if ($lowongan->gambar)
                <img
                    src="{{ asset('storage/' . $lowongan->gambar) }}"
                    alt="Foto {{ $lowongan->posisi }}"
                    class="job-detail-image"
                >
            @else
                <div class="placeholder-img" role="img" aria-label="Foto lokasi kerja"></div>
            @endif

            <section class="stack">
                <h2 class="subtitle">Kualifikasi:</h2>
                <ul class="req-list">
                    @foreach (array_filter(array_map('trim', explode("\n", $lowongan->kualifikasi))) as $baris)
                        <li>{{ $baris }}</li>
                    @endforeach
                </ul>
            </section>

            <a class="btn" href="{{ route('pendaftaran.form', $lowongan) }}">
                Daftar Sekarang
            </a>
        </article>
    </main>

    @include('partials.flash')
    <script src="{{ asset('js/site.js') }}"></script>
</body>

</html>
