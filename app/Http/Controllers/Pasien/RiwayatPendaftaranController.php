<?php

namespace App\Http\Controllers\Pasien;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use Illuminate\Support\Facades\Auth;

class RiwayatPendaftaranController extends Controller
{
    /**
     * Semua pendaftaran poli milik pasien yang sedang login, terbaru di atas.
     */
    public function index()
    {
        $riwayats = DaftarPoli::where('id_pasien', Auth::id())
            ->with(['jadwalPeriksa.dokter.poli', 'periksa'])
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get();

        return view('pasien.riwayat.index', compact('riwayats'));
    }

    /**
     * Detail pemeriksaan: catatan dokter, daftar obat, total biaya.
     * Hanya untuk pendaftaran milik sendiri yang sudah diperiksa.
     */
    public function show($id)
    {
        $daftarPoli = DaftarPoli::where('id_pasien', Auth::id())
            ->with([
                'jadwalPeriksa.dokter.poli',
                'periksa.detailPeriksas.obat',
            ])
            ->findOrFail($id);

        if (! $daftarPoli->periksa) {
            return redirect()->route('pasien.riwayat.index')
                ->with('error', 'Pendaftaran ini belum diperiksa oleh dokter.');
        }

        return view('pasien.riwayat.show', [
            'daftarPoli' => $daftarPoli,
            'periksa' => $daftarPoli->periksa,
        ]);
    }
}
