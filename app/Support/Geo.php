<?php

namespace App\Support;

/**
 * Utilitas geografis: validasi BBox area offline & jarak antar titik.
 */
class Geo
{
    /** Batas area offline Banyumas + Purwokerto. */
    public const BBOX = [
        'west'  => 108.90,
        'south' => -7.75,
        'east'  => 109.75,
        'north' => -7.15,
    ];

    /** Titik acuan pusat Purwokerto untuk hitung jarak pada dasbor. */
    public const PUSAT = ['lat' => -7.4243, 'lon' => 109.2390];

    /** Memeriksa apakah koordinat berada di dalam BBox area offline. */
    public static function dalamBbox(float $lat, float $lon): bool
    {
        return $lon >= self::BBOX['west']
            && $lon <= self::BBOX['east']
            && $lat >= self::BBOX['south']
            && $lat <= self::BBOX['north'];
    }

    /** Jarak antara dua koordinat dalam meter (rumus haversine). */
    public static function jarakMeter(float $lat1, float $lon1, float $lat2, float $lon2): int
    {
        $r = 6371000;
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);

        $a = sin($dLat / 2) ** 2
            + cos(deg2rad($lat1)) * cos(deg2rad($lat2)) * sin($dLon / 2) ** 2;

        return (int) round($r * 2 * atan2(sqrt($a), sqrt(1 - $a)));
    }

    /** Jarak kilometer permintaan dari pusat Purwokerto. */
    public static function jarakKmDariPusat(float $lat, float $lon): float
    {
        return round(self::jarakMeter(self::PUSAT['lat'], self::PUSAT['lon'], $lat, $lon) / 1000, 1);
    }
}
