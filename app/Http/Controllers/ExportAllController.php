<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use App\Models\PindahPenduduk;
use App\Models\RiwayatKematian;
use App\Models\RiwayatPenduduk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\DB;

class ExportAllController extends Controller
{
    public function exportPendudukUmum()
    {
        // Detail penduduk (group by KK)
        $residents = Penduduk::with('household')
            ->get()
            ->groupBy('id_kartu_keluarga');

        // Statistik umum
        $jumlahPenduduk = Penduduk::count();
        $jumlahKk = KartuKeluarga::count();
        $jumlahPendudukPindah = PindahPenduduk::count();
        $jumlahPendudukMeninggal = RiwayatKematian::count();

        // Statistik per tahun
        $jumlahPerTahun = RiwayatPenduduk::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        $pindahPerTahun = PindahPenduduk::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        $meninggalPerTahun = RiwayatKematian::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        // Generate PDF
        $pdf = Pdf::loadView('admin.export_penduduk_pdf', compact(
            'residents',
            'jumlahPenduduk',
            'jumlahKk',
            'jumlahPendudukPindah',
            'jumlahPendudukMeninggal',
            'jumlahPerTahun',
            'pindahPerTahun',
            'meninggalPerTahun'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('laporan_penduduk_umum.pdf');
    }
}
