<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use App\Models\PindahPenduduk;
use App\Models\RiwayatKematian;
use App\Models\RiwayatPenduduk;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExportPdfAdminController extends Controller
{
    public function exportPenduduk()
    {
        $admin = Auth::user();

        // Detail penduduk (group by KK)
        $residents = Penduduk::with('household')
            ->where('id_admin', $admin->id)
            ->get()
            ->groupBy('id_kartu_keluarga');

        // Statistik umum
        $jumlahPenduduk = Penduduk::where('id_admin', $admin->id)->count();
        $jumlahKk = KartuKeluarga::where('id_admin', $admin->id)->count();

        $jumlahPendudukPindah = PindahPenduduk::whereHas('penduduk', function ($q) use ($admin) {
            $q->where('id_admin', $admin->id);
        })->count();

        $jumlahPendudukMeninggal = RiwayatKematian::whereHas('penduduk', function ($q) use ($admin) {
            $q->where('id_admin', $admin->id);
        })->count();

                // 🔹 Statistik per tahun
                // Pertambahan penduduk per tahun (riwayat_penduduk)
        $jumlahPerTahun = RiwayatPenduduk::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->where('id_admin', $admin->id)
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        // Pindah penduduk per tahun
        $pindahPerTahun = PindahPenduduk::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->where('id_admin', $admin->id)
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();

        // Meninggal dunia per tahun
        $meninggalPerTahun = RiwayatKematian::select(
            DB::raw('YEAR(created_at) as tahun'),
            DB::raw('COUNT(*) as jumlah')
        )
        ->where('id_admin', $admin->id)
        ->groupBy('tahun')
        ->orderBy('tahun', 'asc')
        ->get();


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

        return $pdf->download('laporan_penduduk_admin.pdf');
    }
}
