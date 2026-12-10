
<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head', ['judul' => 'Jejak Alumni'])
</head>

<body>

    @include('partials.topbar-user', ['aktif' => 'alumni'])

    <main class="page">

        <div class="stack-lg">

            <header>
                <h1 class="title">Jejak Alumni</h1>
                <p class="text">
                    Lihat di mana alumni bekerja dan baca kisah mereka.
                </p>
            </header>

            <div class="stack grid-2">

                @foreach ($daftar as $item)

                    <article class="card stack">

                        {{-- Foto Alumni --}}
                        @if (!empty($item->gambar))

                            <img
                                src="{{ asset('storage/' . ltrim($item->gambar, '/')) }}"
                                alt="Foto {{ $item->nama }}"
                                class="alumni-image"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">

                            <div class="placeholder-img"
                                style="display:none;"
                                role="img"
                                aria-label="Foto alumni tidak dapat dimuat">
                            </div>

                        @else

                            <div class="placeholder-img"
                                role="img"
                                aria-label="Foto alumni belum tersedia">
                            </div>

                        @endif

                        <div>
                            <h2 class="subtitle">
                                {{ $item->nama }}
                            </h2>

                            <p class="text-small">
                                {{ $item->posisi }} -
                                {{ $item->perusahaan }} &
                                {{ $item->prodi }} -
                                Angkatan {{ $item->angkatan }}
                            </p>
                        </div>

                        <a class="btn btn--small"
                            href="{{ route('alumni.detail', $item) }}">
                            Baca Kisah
                        </a>

                    </article>

                @endforeach

            </div>

        </div>

    </main>

    @include('partials.flash')

    <script src="{{ asset('js/site.js') }}"></script>

</body>
</html>
