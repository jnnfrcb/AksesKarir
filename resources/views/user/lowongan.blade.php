
<!DOCTYPE html>
<html lang="id">

<head>
    @include('partials.head', ['judul' => 'Lowongan'])
</head>

<body>
    @include('partials.topbar-user', ['aktif' => 'lowongan'])

    <main class="page">
        <div class="stack-lg" data-list>

            <h1 class="title">Lowongan Pekerjaan &amp; Magang</h1>

            <div class="search">
                <label class="sr-only" for="cari">Cari posisi</label>

                <svg width="18" height="18" viewBox="0 0 24 24"
                    fill="none" stroke="currentColor"
                    stroke-width="2" stroke-linecap="round"
                    aria-hidden="true">
                    <circle cx="11" cy="11" r="7" />
                    <path d="M20 20l-4-4" />
                </svg>

                <input class="input" id="cari" type="search"
                    placeholder="Cari posisi" data-search>
            </div>

            <div class="chips" role="group"
                aria-label="Filter jenis lowongan">

                <button class="chip is-active" type="button"
                    data-filter="semua" aria-pressed="true">
                    Semua
                </button>

                <button class="chip" type="button"
                    data-filter="pekerjaan" aria-pressed="false">
                    Pekerjaan
                </button>

                <button class="chip" type="button"
                    data-filter="magang" aria-pressed="false">
                    Magang
                </button>

            </div>

            <div class="stack grid-2">

                @foreach ($daftar as $item)

                    <article class="job-card"
                        data-type="{{ $item->jenis }}">

                        {{-- Gambar Lowongan --}}
                        @if (!empty($item->gambar))

                            <img
                                class="job-card-image"
                                src="{{ asset('storage/' . ltrim($item->gambar, '/')) }}"
                                alt="Gambar {{ $item->posisi }}"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='block';">

                            <div class="placeholder-img"
                                style="display:none;"
                                role="img"
                                aria-label="Gambar tidak dapat dimuat">
                            </div>

                        @else

                            <div class="placeholder-img"
                                role="img"
                                aria-label="Gambar lowongan belum tersedia">
                            </div>

                        @endif

                        <h3 class="position">
                            {{ $item->posisi }}
                        </h3>

                        <p class="meta">
                            {{ $item->perusahaan }} - {{ $item->kota }}
                        </p>

                        <div class="tags">

                            @foreach (array_filter(array_map('trim', explode(',', $item->tags ?? ''))) as $tag)

                                <span class="tag">
                                    {{ $tag }}
                                </span>

                            @endforeach

                        </div>

                        <a class="btn btn--small"
                            href="{{ route('lowongan.detail', $item) }}">
                            Lihat Detail
                        </a>

                    </article>

                @endforeach

            </div>

            <p class="empty is-hidden" data-empty>
                Lowongan tidak ditemukan. Coba kata kunci lain.
            </p>

        </div>
    </main>

    @include('partials.flash')

    <script src="{{ asset('js/site.js') }}"></script>

</body>
</html>
