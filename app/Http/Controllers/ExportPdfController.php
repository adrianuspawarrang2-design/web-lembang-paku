<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Penduduk;
use App\Models\PindahPenduduk;
use App\Models\RiwayatKematian;
use App\Models\KartuKeluarga;
use App\Models\Admin;
use Barryvdh\DomPDF\Facade\Pdf;

class ExportPdfController extends Controller
{
    public function exportPenduduk()
    {
        // Ambil semua penduduk beserta relasi kartu keluarga
        $data = Penduduk::with('household')->get();

        // Group per Kartu Keluarga agar view bisa menampilkan per KK
        $residents = $data->groupBy('id_kartu_keluarga');

        // Statistik untuk kartu atas (sesuaikan model jika beda)
        $jumlahDusun = Admin::count();
        $jumlahPenduduk = Penduduk::count();
        $jumlahKk = KartuKeluarga::count();
        $jumlahPendudukPindah = PindahPenduduk::count();
        $jumlahPendudukMeninggal = RiwayatKematian::count();

        // Render view PDF (landscape)
        $pdf = Pdf::loadView('pdf.penduduk', compact(
            'residents',
            'jumlahDusun',
            'jumlahPenduduk',
            'jumlahKk',
            'jumlahPendudukPindah',
            'jumlahPendudukMeninggal'
        ))->setPaper('a4', 'landscape');

        return $pdf->download('data-penduduk.pdf');
    }
}
