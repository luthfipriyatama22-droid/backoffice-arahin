<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Poi;
use App\Models\PoiFoto;
use App\Services\AuditService;
use App\Support\Geo;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

/** CRUD POI - inti pekerjaan dasbor (CRUD ARAHIN §6.1). */
class PoiController extends Controller
{
    /** Daftar & pencarian POI. */
    public function index(Request $request)
    {
        $q = Poi::with(['kategori', 'fotos']);

        if (! $request->boolean('tampil_hapus')) {
            $q->whereNull('dihapus_pada');
        }

        if ($kategori = $request->integer('kategori')) {
            $q->where('kategori_id', $kategori);
        }

        if ($status = $request->string('status')->toString()) {
            $q->where('status', $status);
        }

        if ($cari = trim($request->string('cari')->toString())) {
            $q->where(function ($w) use ($cari) {
                $w->where('nama', 'like', "%{$cari}%")
                  ->orWhere('deskripsi', 'like', "%{$cari}%")
                  ->orWhere('osm_id', 'like', "%{$cari}%");
            });
        }

        return view('arahin.poi', [
            'pois'     => $q->orderBy('nama')->get(),
            'kategori' => Kategori::orderBy('urutan')->get(),
            'jumlahTerhapus' => Poi::whereNotNull('dihapus_pada')->count(),
            'filter'   => [
                'cari'        => $request->string('cari')->toString(),
                'kategori'    => $request->integer('kategori'),
                'status'      => $request->string('status')->toString(),
                'tampilHapus' => $request->boolean('tampil_hapus'),
            ],
        ]);
    }

    /** Tambah POI (status awal draft). */
    public function store(Request $request)
    {
        $this->izinkan('crudPoi');

        $data = $this->validasi($request);
        $request->validate([
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'atribusi_foto' => 'nullable|string|max:200',
        ]);

        if (! Geo::dalamBbox($data['lat'], $data['lon'])) {
            return back()->withInput()->with('error', 'Koordinat berada di luar BBox area offline Banyumas.');
        }

        $duplikat = $this->cariDuplikat($data['lat'], $data['lon'], null);

        $data['slug'] = $this->slugUnik($data['nama']);
        $data['status'] = 'draft';
        $data['sumber'] = 'manual';
        $data['dibuat_oleh'] = auth()->id();
        $data['dibuat_pada'] = now();
        $data['diubah_oleh'] = auth()->id();
        $data['diubah_pada'] = now();

        $data['rating_awal'] = 4.7;

        $poi = Poi::create($data);

        // Foto asli diunggah dari berkas/galeri (opsional saat simpan, wajib saat publish).
        $this->simpanFoto($request, $poi, false);

        AuditService::catat('create', 'poi', $poi->id, null, ['nama' => $poi->nama, 'status' => 'draft']);

        $redirect = back()->with('success', "POI \"{$poi->nama}\" ditambahkan ke staging (draft).");

        if ($duplikat) {
            $redirect->with('warning', "Peringatan duplikat: {$duplikat['meters']} m dari \"{$duplikat['poi']->nama}\".");
        }

        return $redirect;
    }

    /** Ubah POI. */
    public function update(Request $request, Poi $poi)
    {
        $this->izinkan('crudPoi');

        $data = $this->validasi($request);
        $request->validate([
            'foto'          => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
            'atribusi_foto' => 'nullable|string|max:200',
        ]);

        if (! Geo::dalamBbox($data['lat'], $data['lon'])) {
            return back()->withInput()->with('error', 'Koordinat berada di luar BBox area offline Banyumas.');
        }

        $duplikat = $this->cariDuplikat($data['lat'], $data['lon'], $poi->id);
        $lama = ['nama' => $poi->nama, 'status' => $poi->status, 'lat' => $poi->lat, 'lon' => $poi->lon];

        // Status dari editor: validasi tambahan bila ingin published.
        $statusBaru = $request->string('status')->toString();

        if (in_array($statusBaru, ['draft', 'published', 'rejected'], true)) {
            if ($statusBaru === 'published') {
                if (blank($data['deskripsi'])) {
                    return back()->withInput()->with('error', 'Gagal publish: deskripsi wajib diisi.');
                }

                if ($poi->fotos()->count() === 0 && ! $request->hasFile('foto')) {
                    return back()->withInput()->with('error', 'Gagal publish: POI wajib punya minimal 1 foto asli.');
                }
            }

            $data['status'] = $statusBaru;
        }

        $data['diubah_oleh'] = auth()->id();
        $data['diubah_pada'] = now();

        $poi->update($data);

        // Foto baru dari editor menggantikan foto utama lama (foto lama tetap tersimpan sebagai arsip).
        $this->simpanFoto($request, $poi, true);

        AuditService::catat('update', 'poi', $poi->id, $lama, ['nama' => $poi->nama, 'status' => $poi->status]);

        $redirect = back()->with('success', "POI \"{$poi->nama}\" berhasil diperbarui.");

        if ($duplikat) {
            $redirect->with('warning', "Peringatan duplikat: {$duplikat['meters']} m dari \"{$duplikat['poi']->nama}\".");
        }

        return $redirect;
    }

    /** Soft delete POI. */
    public function destroy(Poi $poi)
    {
        $this->izinkan('crudPoi');

        $nama = $poi->nama;
        $berkasFoto = $this->hapusFotoPoi($poi);

        // Hapus benar-benar dari database supaya dasbor dan isi database selalu sama.
        $poi->delete();

        AuditService::catat('delete', 'poi', $poi->id, [
            'nama' => $nama,
            'mode' => 'permanen_dari_dasbor',
            'foto' => $berkasFoto,
        ], null);

        return back()->with('success', "POI \"{$nama}\" dihapus dari database beserta " . count($berkasFoto) . ' fotonya.');
    }

    /** Hapus seluruh baris poi_foto milik POI (beserta berkasnya) dan kembalikan daftar nama berkas. */
    private function hapusFotoPoi(Poi $poi): array
    {
        $berkasFoto = [];

        foreach ($poi->fotos as $foto) {
            $berkasFoto[] = $foto->berkas;
            $path = public_path('uploads/poi/' . $foto->berkas);
            if (is_file($path)) {
                @unlink($path);
            }
            $foto->delete();
        }

        return $berkasFoto;
    }

    /** Publikasikan POI (wajib deskripsi + foto + di dalam BBox). */
    public function publish(Poi $poi)
    {
        $this->izinkan('crudPoi');

        if (! $poi->dalamBbox()) {
            return back()->with('error', 'Gagal: koordinat di luar BBox Banyumas.');
        }

        if (blank($poi->deskripsi)) {
            return back()->with('error', 'Gagal: deskripsi wajib diisi sebelum publish.');
        }

        if ($poi->fotos()->count() === 0) {
            return back()->with('error', 'Gagal: POI wajib memiliki minimal 1 foto asli untuk publish.');
        }

        $lama = $poi->status;
        $poi->update(['status' => 'published', 'diubah_oleh' => auth()->id(), 'diubah_pada' => now()]);

        AuditService::catat('update', 'poi', $poi->id, ['status' => $lama], ['status' => 'published']);

        return back()->with('success', "\"{$poi->nama}\" dipublikasikan ke staging rilis berikutnya.");
    }

    /** Gabungkan POI duplikat: sumber -> tujuan. */
    public function merge(Request $request, Poi $poi)
    {
        $this->izinkan('crudPoi');

        $tujuan = Poi::findOrFail($request->integer('tujuan_id'));

        $poi->update(['status' => 'merged', 'merged_ke' => $tujuan->id, 'diubah_pada' => now(), 'diubah_oleh' => auth()->id()]);

        AuditService::catat('update', 'poi', $poi->id, ['status' => 'draft'], ['status' => 'merged', 'merged_ke' => $tujuan->id]);

        return back()->with('success', "Duplikat \"{$poi->nama}\" digabungkan ke \"{$tujuan->nama}\".");
    }

    /** Validasi input POI. */
    private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama'          => 'required|string|max:255',
            'kategori_id'   => 'required|exists:kategori,id',
            'deskripsi'     => 'nullable|string|max:300',
            'lat'           => 'required|numeric|between:-90,90',
            'lon'           => 'required|numeric|between:-180,180',
            'jam_buka'      => 'nullable|string|max:120',
            'rentang_harga' => 'nullable|in:murah,sedang,mahal',
            'kontak'        => 'nullable|string|max:120',
        ]);

        $data['fasilitas'] = array_values(array_filter((array) $request->input('fasilitas', [])));

        return $data;
    }

    /**
     * Simpan berkas foto yang diunggah dari editor POI ke public/uploads/poi.
     * Mengembalikan nama berkas bila berhasil, null bila tidak ada unggahan.
     */
    private function simpanFoto(Request $request, Poi $poi, bool $gantiUtama): ?string
    {
        if (! $request->hasFile('foto')) {
            return null;
        }

        $berkas = $request->file('foto');
        $dasar = Str::slug(pathinfo($berkas->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'foto-poi';
        $nama = $dasar . '-' . Str::lower(Str::random(6)) . '.' . $berkas->getClientOriginalExtension();

        $tujuan = public_path('uploads/poi');
        if (! is_dir($tujuan)) {
            mkdir($tujuan, 0775, true);
        }

        $berkas->move($tujuan, $nama);

        // Tepat satu foto utama per POI.
        if ($gantiUtama) {
            PoiFoto::where('poi_id', $poi->id)->update(['utama' => false]);
        }

        PoiFoto::create([
            'poi_id'   => $poi->id,
            'berkas'   => $nama,
            'atribusi' => trim((string) $request->input('atribusi_foto')) ?: 'Unggahan admin Arahin',
            'utama'    => true,
            'urutan'   => (int) $poi->fotos()->count() + 1,
        ]);

        return $nama;
    }

    /**
     * Pulihkan POI yang dihapus lembut (kolom dihapus_pada dikosongkan).
     */
    public function pulihkan(Poi $poi)
    {
        $this->izinkan('crudPoi');

        if (! $poi->dihapus_pada) {
            return back()->with('warning', 'POI ini tidak sedang dalam status terhapus.');
        }

        $poi->update([
            'dihapus_pada' => null,
            'diubah_oleh'  => auth()->id(),
            'diubah_pada'  => now(),
        ]);

        AuditService::catat('update', 'poi', $poi->id,
            ['dihapus_pada' => 'terisi', 'status' => $poi->status],
            ['dihapus_pada' => null, 'aksi' => 'pulihkan']);

        return back()->with('success', "POI \"{$poi->nama}\" dipulihkan dan tampil kembali di daftar.");
    }

    /**
     * Hapus POI secara permanen dari database beserta baris foto dan berkasnya.
     * Hanya boleh untuk POI yang sudah dihapus lembut.
     */
    public function hapusPermanen(Poi $poi)
    {
        $this->izinkan('crudPoi');

        if (! $poi->dihapus_pada) {
            return back()->with('error', 'Hapus permanen hanya untuk POI yang sudah dihapus lembut. Pakai tombol hapus biasa lebih dulu.');
        }

        $nama = $poi->nama;
        $berkasFoto = $this->hapusFotoPoi($poi);

        $poi->delete();

        AuditService::catat('delete', 'poi', $poi->id, [
            'nama'    => $nama,
            'mode'    => 'permanen',
            'foto'    => $berkasFoto,
        ], null);

        return back()->with('success', "POI \"{$nama}\" dihapus permanen dari database beserta " . count($berkasFoto) . ' fotonya.');
    }

    /** Deteksi POI lain dalam radius 100 m (dihitung di PHP, bukan SQL float). */
    private function cariDuplikat(float $lat, float $lon, ?int $kecualiId): ?array
    {
        $kandidat = Poi::aktif()->where('status', '!=', 'merged')
            ->when($kecualiId, fn ($q) => $q->where('id', '!=', $kecualiId))
            ->get();

        $terdekat = null;

        foreach ($kandidat as $lain) {
            $jarak = Geo::jarakMeter($lat, $lon, $lain->lat, $lain->lon);

            if ($jarak <= 100 && ($terdekat === null || $jarak < $terdekat['meters'])) {
                $terdekat = ['poi' => $lain, 'meters' => $jarak];
            }
        }

        return $terdekat;
    }

    /** Membuat slug unik dari nama POI. */
    private function slugUnik(string $nama): string
    {
        $dasar = Str::slug($nama) ?: 'poi';
        $slug = $dasar;
        $n = 1;

        while (Poi::where('slug', $slug)->exists()) {
            $slug = $dasar . '-' . ++$n;
        }

        return $slug;
    }
}
