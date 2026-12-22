<?php

namespace App\Http\Controllers\Dokter;

use App\Http\Controllers\Controller;
use App\Models\DaftarPoli;
use App\Models\DetailPeriksa;
use App\Models\Obat;
use App\Models\Periksa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeriksaPasienController extends Controller
{
    /** Biaya jasa dokter yang ditambahkan ke setiap pemeriksaan. */
    private const BIAYA_JASA_DOKTER = 150000;

    public function index()
    {
        $dokterId = Auth::id();

        $daftarPasien = DaftarPoli::with(['pasien', 'jadwalPeriksa', 'periksas'])
            ->whereHas('jadwalPeriksa', function ($query) use ($dokterId) {
                $query->where('id_dokter', $dokterId);
            })
            ->orderBy('no_antrian')
            ->get();

        return view('dokter.periksa-pasien.index', compact('daftarPasien'));
    }

    public function create($id)
    {
        // Pastikan pendaftaran ini milik jadwal dokter yang sedang login
        $this->daftarPoliMilikDokter($id);

        $obats = Obat::orderBy('nama_obat')->get();
        return view('dokter.periksa-pasien.create', compact('obats', 'id'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_daftar_poli' => 'required|exists:daftar_poli,id',
            'obat_json' => 'required|json',
            'catatan' => 'nullable|string',
        ], [
            'obat_json.required' => 'Pilih minimal satu obat.',
            'obat_json.json' => 'Data obat tidak valid.',
        ]);

        $daftarPoli = $this->daftarPoliMilikDokter($request->id_daftar_poli);

        if ($daftarPoli->periksas()->exists()) {
            return redirect()->route('periksa-pasien.index')
                ->with('error', 'Pasien ini sudah diperiksa.');
        }

        $obatIds = collect(json_decode($request->obat_json, true))
            ->filter()
            ->unique()
            ->values();

        if ($obatIds->isEmpty()) {
            return back()->withInput()->withErrors(['obat_json' => 'Pilih minimal satu obat.']);
        }

        try {
            DB::transaction(function () use ($request, $daftarPoli, $obatIds) {
                // lockForUpdate: cegah stok dikurangi bersamaan oleh dua dokter
                $obats = Obat::whereIn('id', $obatIds)->lockForUpdate()->get();

                if ($obats->count() !== $obatIds->count()) {
                    throw new \DomainException('Ada obat yang tidak ditemukan.');
                }

                foreach ($obats as $obat) {
                    if ($obat->stok < 1) {
                        throw new \DomainException("Stok obat \"{$obat->nama_obat}\" habis.");
                    }
                }

                // Biaya dihitung di server dari harga obat di database
                $totalBiaya = $obats->sum('harga') + self::BIAYA_JASA_DOKTER;

                $periksa = Periksa::create([
                    'id_daftar_poli' => $daftarPoli->id,
                    'tgl_periksa' => now(),
                    'catatan' => $request->catatan,
                    'biaya_periksa' => $totalBiaya,
                ]);

                foreach ($obats as $obat) {
                    DetailPeriksa::create([
                        'id_periksa' => $periksa->id,
                        'id_obat' => $obat->id,
                    ]);

                    $obat->decrement('stok');
                }
            });
        } catch (\DomainException $e) {
            return back()->withInput()->withErrors(['obat_json' => $e->getMessage()]);
        }

        return redirect()
            ->route('periksa-pasien.index')
            ->with('success', 'Data periksa berhasil disimpan. Stok obat telah diperbarui.');
    }

    private function daftarPoliMilikDokter($id): DaftarPoli
    {
        return DaftarPoli::whereHas('jadwalPeriksa', function ($query) {
            $query->where('id_dokter', Auth::id());
        })->findOrFail($id);
    }
}
