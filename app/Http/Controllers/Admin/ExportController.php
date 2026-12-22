<?php

namespace App\Http\Controllers\Admin;

use App\Exports\DokterExport;
use App\Exports\ObatExport;
use App\Exports\PasienExport;
use App\Http\Controllers\Controller;
use App\Models\Obat;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;

class ExportController extends Controller
{
    // ---------- DOKTER ----------
    public function dokterExcel()
    {
        return Excel::download(new DokterExport, 'data-dokter.xlsx');
    }

    public function dokterPdf()
    {
        $dokters = User::where('role', 'dokter')->with('poli')->orderBy('nama')->get();

        return Pdf::loadView('admin.exports.dokter-pdf', compact('dokters'))
            ->setPaper('a4', 'landscape')
            ->download('data-dokter.pdf');
    }

    // ---------- PASIEN ----------
    public function pasienExcel()
    {
        return Excel::download(new PasienExport, 'data-pasien.xlsx');
    }

    public function pasienPdf()
    {
        $pasiens = User::where('role', 'pasien')->orderBy('nama')->get();

        return Pdf::loadView('admin.exports.pasien-pdf', compact('pasiens'))
            ->setPaper('a4', 'landscape')
            ->download('data-pasien.pdf');
    }

    // ---------- OBAT ----------
    public function obatExcel()
    {
        return Excel::download(new ObatExport, 'data-obat.xlsx');
    }

    public function obatPdf()
    {
        $obats = Obat::orderBy('nama_obat')->get();

        return Pdf::loadView('admin.exports.obat-pdf', compact('obats'))
            ->setPaper('a4', 'portrait')
            ->download('data-obat.pdf');
    }
}
