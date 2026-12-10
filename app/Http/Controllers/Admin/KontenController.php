<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{Alumni, Lowongan, Tip};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

// Satu controller CRUD untuk lowongan, alumni, dan tips
class KontenController extends Controller
{
    // kolom => [label, aturan validasi, pilihan | 'area']
    private function atur(string $jenis): array
    {
        $teks = 'required|string|max:150';
        $panjang = 'required|string|max:10000';

        return match ($jenis) {
            'lowongan' => [
                'judul' => 'Lowongan',
                'model' => Lowongan::class,
                'utama' => 'posisi',
                'kolom' => [
                    'posisi' => ['Posisi', $teks],
                    'perusahaan' => ['Perusahaan', $teks],
                    'kota' => ['Kota', $teks],
                    'jenis' => [
                        'Jenis',
                        'required|in:pekerjaan,magang',
                        [
                            'pekerjaan' => 'Pekerjaan',
                            'magang' => 'Magang'
                        ]
                    ],
                    'tags' => [
                        'Label (pisahkan dengan koma)',
                        'nullable|string|max:255'
                    ],
                    'kualifikasi' => [
                        'Kualifikasi (satu per baris)',
                        'nullable|string|max:5000',
                        'area'
                    ],
                ]
            ],

            'alumni' => [
                'judul' => 'Jejak Alumni',
                'model' => Alumni::class,
                'utama' => 'nama',
                'kolom' => [
                    'nama' => ['Nama', $teks],
                    'posisi' => ['Posisi', $teks],
                    'perusahaan' => ['Perusahaan', $teks],
                    'prodi' => ['Prodi', $teks],
                    'angkatan' => [
                        'Angkatan',
                        'required|string|max:10'
                    ],
                    'kisah' => ['Kisah', $panjang, 'area'],
                ]
            ],

            'tips' => [
                'judul' => 'Tips Karir',
                'model' => Tip::class,
                'utama' => 'judul',
                'kolom' => [
                    'judul' => ['Judul', $teks],
                    'kategori' => [
                        'Kategori',
                        'required|in:cv,wawancara,hak-kerja',
                        [
                            'cv' => 'CV',
                            'wawancara' => 'Wawancara',
                            'hak-kerja' => 'Hak Kerja'
                        ]
                    ],
                    'deskripsi' => [
                        'Deskripsi singkat',
                        'required|string|max:255'
                    ],
                    'isi' => ['Isi', $panjang, 'area'],
                ]
            ],
        };
    }

    public function index(string $jenis)
    {
        $atur = $this->atur($jenis);

        return view('admin.daftar', $atur + [
            'jenis' => $jenis,
            'daftar' => $atur['model']::orderByDesc('id')->get()
        ]);
    }

    public function form(string $jenis, ?int $id = null)
    {
        $atur = $this->atur($jenis);

        $item = $id
            ? $atur['model']::findOrFail($id)
            : new $atur['model'];

        return view('admin.form', $atur + compact('jenis', 'item'));
    }

    public function simpan(Request $request, string $jenis, ?int $id = null)
    {
        $atur = $this->atur($jenis);

        $item = $id
            ? $atur['model']::findOrFail($id)
            : new $atur['model'];

        // Validasi kolom sesuai jenis konten
        $aturan = array_map(
            fn ($k) => $k[1],
            $atur['kolom']
        );

        // Validasi tambahan untuk lowongan dan alumni
        if (in_array($jenis, ['lowongan', 'alumni'])) {
            $aturan['gambar'] =
                'nullable|image|mimes:jpg,jpeg,png,webp|max:4096';

            $aturan['hapus_gambar'] = 'nullable|boolean';
        }

        $data = $request->validate($aturan);

        // Mengambil file gambar dan pilihan hapus
        $gambar = $request->file('gambar');
        $hapusGambar = $request->boolean('hapus_gambar');

        unset($data['gambar'], $data['hapus_gambar']);

        // Menyimpan data utama
        $item->fill(array_map(
            fn ($v) => $v ?? '',
            $data
        ));

        // Proses gambar untuk lowongan dan alumni
        if (in_array($jenis, ['lowongan', 'alumni'])) {

            // Menghapus gambar lama jika diganti atau dihapus
            if (($gambar || $hapusGambar) && $item->gambar) {
                Storage::disk('public')->delete($item->gambar);
                $item->gambar = null;
            }

            // Upload gambar baru sesuai jenis konten
            if ($gambar) {
                $folder = $jenis === 'alumni'
                    ? 'alumni'
                    : 'lowongan';

                $item->gambar = $gambar->store($folder, 'public');
            }
        }

        $item->save();

        return redirect()->route('admin.index', $jenis)
            ->with('pesan', 'Data berhasil disimpan.');
    }

    public function hapus(string $jenis, int $id)
    {
        $atur = $this->atur($jenis);

        $item = $atur['model']::findOrFail($id);

        // Menghapus gambar jika data lowongan atau alumni dihapus
        if (in_array($jenis, ['lowongan', 'alumni']) && $item->gambar) {
            Storage::disk('public')->delete($item->gambar);
        }

        $item->delete();

        return redirect()->route('admin.index', $jenis)
            ->with('pesan', 'Data berhasil dihapus.');
    }
}
