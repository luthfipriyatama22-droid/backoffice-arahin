<?php

namespace App\Models;

use App\Support\Geo;
use Illuminate\Database\Eloquent\Model;

/** POI - Point of Interest (CRUD ARAHIN §5 - tabel poi). */
class Poi extends Model
{
    protected $table = 'poi';
    public $timestamps = false;

    protected $fillable = [
        'nama', 'slug', 'kategori_id', 'deskripsi', 'lat', 'lon',
        'jam_buka', 'rentang_harga', 'fasilitas', 'kontak', 'rating_awal',
        'tag', 'status', 'sumber', 'osm_id', 'merged_ke',
        'dibuat_oleh', 'dibuat_pada', 'diubah_oleh', 'diubah_pada', 'dihapus_pada',
    ];

    protected $casts = [
        'fasilitas'   => 'array',
        'tag'         => 'array',
        'lat'         => 'float',
        'lon'         => 'float',
        'rating_awal' => 'float',
        'dibuat_pada' => 'datetime',
        'diubah_pada' => 'datetime',
        'dihapus_pada'=> 'datetime',
    ];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function fotos()
    {
        return $this->hasMany(PoiFoto::class, 'poi_id')->orderBy('urutan');
    }

    public function ditargetMerge()
    {
        return $this->belongsTo(Poi::class, 'merged_ke');
    }

    /** Hanya POI yang belum dihapus (soft delete). */
    public function scopeAktif($query)
    {
        return $query->whereNull('dihapus_pada');
    }

    /** Foto utama POI (bila ada). */
    public function fotoUtama(): ?PoiFoto
    {
        return $this->fotos->firstWhere('utama', true) ?? $this->fotos->first();
    }

    /** URL foto utama bila berkasnya benar-benar ada di public/uploads/poi. */
    public function fotoUtamaUrl(): ?string
    {
        $foto = $this->fotoUtama();

        if (! $foto) {
            return null;
        }

        $relatif = 'uploads/poi/' . $foto->berkas;

        return file_exists(public_path($relatif)) ? asset($relatif) : null;
    }

    /** Koordinat berada di dalam BBox area offline. */
    public function dalamBbox(): bool
    {
        return Geo::dalamBbox($this->lat, $this->lon);
    }

    /** Jarak (km) dari pusat kota Purwokerto. */
    public function jarakKm(): float
    {
        return Geo::jarakKmDariPusat($this->lat, $this->lon);
    }

    /** Estimasi waktu tempuh (menit) memakai kecepatan kelas jalan primer. */
    public function waktuMenit(): int
    {
        $primer = ProfilKecepatan::where('kelas_jalan', 'primary')->value('km_per_jam') ?: 40;
        $pengali = (float) (PengaturanRute::ambil('pengali_jam_sibuk') ?? 1);

        return max(1, (int) round(($this->jarakKm() / $primer) * 60 * $pengali));
    }

    /** POI lain berjarak <= 100 m (deteksi duplikat). */
    public function duplikatTerdekat(): ?array
    {
        // Catatan: filter bounding-box TIDAK memakai whereBetween pada kolom REAL,
        // karena pembandingan float lewat binding SQLite tidak konsisten
        // (kadang menghasilkan 0 baris). Jumlah POI terkurasi kecil, jadi jarak
        // dihitung langsung di PHP.
        $kandidat = static::aktif()
            ->where('id', '!=', $this->id)
            ->where('status', '!=', 'merged')
            ->get();

        $terdekat = null;

        foreach ($kandidat as $lain) {
            $jarak = Geo::jarakMeter($this->lat, $this->lon, $lain->lat, $lain->lon);

            if ($jarak <= 100 && ($terdekat === null || $jarak < $terdekat['meters'])) {
                $terdekat = ['poi' => $lain, 'meters' => $jarak];
            }
        }

        return $terdekat;
    }
}
