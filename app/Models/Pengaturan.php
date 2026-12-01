<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * Tabel konfigurasi tunggal sesuai ERD MK-1: PENGATURAN(kelompok, kunci, nilai).
 *
 * Menggantikan tiga tabel lama (profil_kecepatan, pengaturan_rute, pengaturan_app)
 * yang di ERD §4 digabung menjadi satu. Pengelompokan yang dipakai:
 *   - kelompok "kecepatan" : satu baris per kelas jalan (nilai JSON: km_per_jam, label)
 *   - kelompok "rute"      : parameter mesin rute + titik uji simulasi
 *   - kelompok "app"       : versi minimum, pengumuman, saklar AI Planner
 */
class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    /** Kunci primer gabungan (kelompok, kunci) — bukan auto-increment. */
    protected $primaryKey = null;

    public $incrementing = false;

    public $timestamps = false;

    protected $fillable = ['kelompok', 'kunci', 'nilai', 'diubah_oleh', 'diubah_pada'];

    /** Ambil satu nilai pengaturan. */
    public static function ambil(string $kunci, mixed $default = null, string $kelompok = 'app'): mixed
    {
        $nilai = static::query()
            ->where('kelompok', $kelompok)
            ->where('kunci', $kunci)
            ->value('nilai');

        return $nilai ?? $default;
    }

    /** Simpan (tambah/ubah) satu nilai pengaturan. */
    public static function simpan(string $kunci, mixed $nilai, string $kelompok = 'app'): void
    {
        static::query()->updateOrInsert(
            ['kelompok' => $kelompok, 'kunci' => $kunci],
            [
                'nilai'      => (string) $nilai,
                'diubah_oleh'=> auth()->id(),
                'diubah_pada'=> now(),
            ]
        );
    }

    /** Semua pasangan kunci => nilai dalam satu kelompok. */
    public static function kelompok(string $kelompok): array
    {
        return static::query()
            ->where('kelompok', $kelompok)
            ->pluck('nilai', 'kunci')
            ->all();
    }

    /**
     * Profil kecepatan per kelas jalan.
     * Nilai disimpan sebagai JSON: {"km_per_jam": 42, "label": "..."}.
     *
     * @return array<int, array{kelas_jalan:string,label:string,km_per_jam:float}>
     */
    public static function profilKecepatan(): array
    {
        return static::query()
            ->where('kelompok', 'kecepatan')
            ->orderBy('kunci')
            ->get()
            ->map(function (self $baris) {
                $data = json_decode((string) $baris->nilai, true) ?: [];

                return [
                    'kelas_jalan' => $baris->kunci,
                    'label'       => (string) ($data['label'] ?? ''),
                    'km_per_jam'  => (float) ($data['km_per_jam'] ?? 0),
                ];
            })
            ->all();
    }

    /** Kecepatan (km/jam) untuk satu kelas jalan. */
    public static function kmPerJam(string $kelas): float
    {
        $data = json_decode((string) static::ambil($kelas, '', 'kecepatan'), true) ?: [];

        return (float) ($data['km_per_jam'] ?? 0);
    }

    /** Ubah kecepatan satu kelas jalan tanpa menghapus labelnya. */
    public static function simpanKecepatan(string $kelas, float $kmPerJam): void
    {
        $data = json_decode((string) static::ambil($kelas, '', 'kecepatan'), true) ?: [];
        $data['km_per_jam'] = $kmPerJam;

        static::simpan($kelas, json_encode($data, JSON_UNESCAPED_UNICODE), 'kecepatan');
    }
}