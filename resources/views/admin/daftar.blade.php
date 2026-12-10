
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['judul' => $judul])
</head>
<body>
    @include('partials.topbar-admin')

    <main class="page">
        <div class="stack-lg">

            <h1 class="title">Kelola {{ $judul }}</h1>

            <a class="btn" href="{{ route('admin.tambah', $jenis) }}">
                Tambah {{ $judul }}
            </a>

            <div class="stack grid-2">

                @forelse ($daftar as $item)

                    <article class="card stack">

                        {{-- Gambar untuk lowongan dan kisah alumni --}}
                        @if (in_array($jenis, ['lowongan', 'alumni']) && $item->gambar)

                            <img
                                src="{{ asset('storage/' . $item->gambar) }}"
                                alt="Gambar {{ $item->$utama }}"
                                class="job-admin-thumb"
                                loading="lazy"
                            >

                        @endif

                        <h2 class="subtitle">{{ $item->$utama }}</h2>

                        {{-- Informasi tambahan khusus lowongan --}}
                        @if ($jenis === 'lowongan')

                            <p class="text-small">
                                {{ $item->perusahaan }} · {{ $item->kota }}
                            </p>

                            <span class="badge">
                                {{ $item->jenis === 'magang' ? 'Magang' : 'Pekerjaan' }}
                            </span>

                        @endif

                        <a
                            class="btn btn--small"
                            href="{{ route('admin.edit', [$jenis, $item->id]) }}"
                        >
                            Ubah
                        </a>

                        <form
                            class="stack"
                            method="POST"
                            action="{{ route('admin.hapus', [$jenis, $item->id]) }}"
                            onsubmit="return confirm('Hapus data ini?')"
                        >
                            @csrf
                            @method('DELETE')

                            <button class="btn btn--small" type="submit">
                                Hapus
                            </button>

                        </form>

                    </article>

                @empty

                    <p class="empty">Belum ada data.</p>

                @endforelse

            </div>
        </div>
    </main>

    @include('partials.flash')

    <script src="{{ asset('js/site.js') }}"></script>
</body>
</html>
