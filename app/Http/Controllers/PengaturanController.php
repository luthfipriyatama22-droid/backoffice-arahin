<?php

namespace App\Http\Controllers;

use App\Models\PengaturanApp;
use App\Models\Trayek;
use App\Services\AuditService;
use Illuminate\Http\Request;

/** Trayek, pengumuman, versi minimum & saklar fitur - CRUD ARAHIN §6.11, §6.12. */
class PengaturanController extends Controller
{
    public function index()
    {
        return view('arahin.pengaturan', [
            'trayek'     => Trayek::orderBy('id')->get(),
            'pengaturan' => [
                'versi_minimum'    => PengaturanApp::ambil('versi_minimum', '1.0.0'),
                'ai_planner_aktif' => (bool) PengaturanApp::ambil('ai_planner_aktif', false),
                'pengumuman'       => PengaturanApp::ambil('pengumuman', ''),
            ],
        ]);
    }

    /** Tambah trayek angkutan umum. */
    public function storeTrayek(Request $request)
    {
        $this->izinkan('publishRilis');

        $data = $request->validate([
            'nama'   => 'required|string|max:160',
            'moda'   => 'nullable|string|max:80',
            'rute'   => 'nullable|string|max:255',
            'tarif'  => 'nullable|string|max:40',
            'jadwal' => 'nullable|string|max:80',
        ]);

        $trayek = Trayek::create($data);

        AuditService::catat('create', 'trayek', $trayek->id, null, ['nama' => $trayek->nama]);

        return back()->with('success', "Trayek \"{$trayek->nama}\" ditambahkan.");
    }

    /** Ubah pengaturan aplikasi pengguna. */
    public function updateApp(Request $request)
    {
        $this->izinkan('publishRilis');

        $data = $request->validate([
            'versi_minimum' => 'required|string|max:20',
            'pengumuman'    => 'nullable|string|max:500',
        ]);

        PengaturanApp::simpan('versi_minimum', $data['versi_minimum']);
        PengaturanApp::simpan('pengumuman', $data['pengumuman'] ?? '');

        AuditService::catat('update', 'pengaturan_app', null, null, $data);

        return back()->with('success', 'Pengaturan aplikasi diperbarui.');
    }

    /** Saklar fitur AI Mobility Planner. */
    public function toggleAi()
    {
        $this->izinkan('publishRilis');

        $baru = ! (bool) PengaturanApp::ambil('ai_planner_aktif', false);
        PengaturanApp::simpan('ai_planner_aktif', $baru ? 1 : 0);

        AuditService::catat('update', 'pengaturan_app', null,
            ['ai_planner_aktif' => ! $baru], ['ai_planner_aktif' => $baru]);

        return back()->with('success', 'Saklar AI Mobility Planner ' . ($baru ? 'diaktifkan' : 'dinonaktifkan') . '.');
    }
}
