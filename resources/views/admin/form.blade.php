
<!DOCTYPE html>
<html lang="id">
<head>
    @include('partials.head', ['judul' => $judul])
</head>
<body>
    @include('partials.topbar-admin')

    <main class="page">
        <div class="stack-lg narrow">

            <h1 class="title">
                {{ $item->exists ? 'Ubah' : 'Tambah' }} {{ $judul }}
            </h1>

            <form
                class="stack"
                method="POST"
                enctype="{{ in_array($jenis, ['lowongan', 'alumni']) ? 'multipart/form-data' : 'application/x-www-form-urlencoded' }}"
                action="{{ $item->exists
                    ? route('admin.update', [$jenis, $item->id])
                    : route('admin.store', $jenis) }}"
            >

                @csrf

                @if ($item->exists)
                    @method('PUT')
                @endif

                {{-- Form input sesuai jenis konten --}}
                @foreach ($kolom as $nama => $k)
                    <div class="field">

                        <label for="{{ $nama }}">
                            {{ $k[0] }}
                        </label>

                        @if (is_array($k[2] ?? null))

                            <select
                                class="input"
                                id="{{ $nama }}"
                                name="{{ $nama }}"
                            >
                                @foreach ($k[2] as $nilai => $teks)
                                    <option
                                        value="{{ $nilai }}"
                                        @selected(old($nama, $item->$nama) === $nilai)
                                    >
                                        {{ $teks }}
                                    </option>
                                @endforeach
                            </select>

                        @elseif (($k[2] ?? '') === 'area')

                            <textarea
                                class="textarea"
                                id="{{ $nama }}"
                                name="{{ $nama }}"
                            >{{ old($nama, $item->$nama) }}</textarea>

                        @else

                            <input
                                class="input"
                                id="{{ $nama }}"
                                name="{{ $nama }}"
                                type="text"
                                value="{{ old($nama, $item->$nama) }}"
                            >

                        @endif

                    </div>
                @endforeach

                {{-- Upload gambar khusus lowongan dan alumni --}}
                @if (in_array($jenis, ['lowongan', 'alumni']))

                    <div class="field">

                        <label for="gambar">
                            Gambar {{ $jenis === 'alumni' ? 'Alumni' : 'Lowongan' }} (Opsional)
                        </label>

                        {{-- Preview gambar yang sudah tersimpan --}}
                        @if ($item->exists && $item->gambar)

                            <div class="job-image-container">

                                <p>Gambar Saat Ini:</p>

                                <img
                                    src="{{ asset('storage/' . $item->gambar) }}"
                                    alt="Gambar {{ $jenis === 'alumni' ? $item->nama : $item->posisi }}"
                                    class="job-image-preview"
                                >

                            </div>

                        @endif

                        {{-- Input upload gambar --}}
                        <input
                            class="input"
                            id="gambar"
                            name="gambar"
                            type="file"
                            accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                        >

                        <small>
                            Format gambar JPG, JPEG, PNG, atau WEBP.
                            Maksimal ukuran file 4 MB.
                        </small>

                        {{-- Pilihan menghapus gambar --}}
                        @if ($item->exists && $item->gambar)

                            <label class="delete-image-option">
                                <input
                                    type="checkbox"
                                    name="hapus_gambar"
                                    value="1"
                                >
                                Hapus gambar saat menyimpan
                            </label>

                        @endif

                    </div>

                @endif

                <button class="btn" type="submit">
                    Simpan
                </button>

            </form>

        </div>
    </main>

    @include('partials.flash')

    <script src="{{ asset('js/site.js') }}"></script>

</body>
</html>
