<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use App\Models\PindahPenduduk;
use App\Models\RiwayatKematian;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class ExportPdfAdminController extends Controller
{
    public function exportPenduduk()
    {
        $admin = Auth::user();

        // Ambil semua penduduk milik admin
        $residents = Penduduk::with('household')
            ->where('id_admin', $admin->id)
            ->get()
            ->groupBy('id_kartu_keluarga');

        // Statistik
        $jumlahPenduduk = Penduduk::where('id_admin', $admin->id)->count();
        $jumlahKk = KartuKeluarga::where('id_admin', $admin->id)->count();
        $jumlahPendudukPindah = PindahPenduduk::whereHas('penduduk', function ($q) use ($admin) {
            $q->where('id_admin', $admin->id);
        })->count();
        $jumlahPendudukMeninggal = RiwayatKematian::whereHas('penduduk', function ($q) use ($admin) {
            $q->where('id_admin', $admin->id);
        })->count();

        $pdf = Pdf::loadView('admin.export_penduduk_pdf', compact(
            'residents',
            'jumlahPenduduk',
            'jumlahKk',
            'jumlahPendudukPindah',
            'jumlahPendudukMeninggal'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan_penduduk_admin.pdf');
    }
}
