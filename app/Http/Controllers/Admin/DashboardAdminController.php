<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use App\Models\Penduduk;
use App\Models\PindahPenduduk;
use App\Models\RiwayatKematian;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::user(); // Ambil data admin yang login

        // Penduduk hanya untuk dusun/admin yang login
        $residents = Penduduk::with('household')
            ->where('id_admin', $admin->id)
            ->when($request->search, function ($query) use ($request) {
                $search = $request->search;
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%")
                      ->orWhereHas('household', function ($q) use ($search) {
                          $q->where('nomor_kartu_keluarga', 'like', "%{$search}%")
                            ->orWhere('alamat', 'like', "%{$search}%");
                      });
                });
            })
            ->get()
            ->groupBy('id_kartu_keluarga');

        // Statistik khusus admin dusun yang login
        $jumlahKk = KartuKeluarga::where('id_admin', $admin->id)->count();
        $jumlahPenduduk = Penduduk::where('id_admin', $admin->id)->count();
        $jumlahPendudukPindah = PindahPenduduk::where('id_admin', $admin->id)->count();
        $jumlahPendudukMeninggal = RiwayatKematian::where('id_admin', $admin->id)->count();

        return view('admin.dashboard', compact(
            'residents',
            'jumlahKk',
            'jumlahPenduduk',
            'jumlahPendudukPindah',
            'jumlahPendudukMeninggal'
        ));
    }



    public function exportPenduduk()
    {
        $admin = Auth::user();

        $residents = Penduduk::with('household')
            ->where('id_admin', $admin->id) // 🔒 hanya data admin login
            ->get()
            ->groupBy('id_kartu_keluarga');

        $pdf = Pdf::loadView('admin.export_penduduk_pdf', compact('residents'));
        return $pdf->download('data_penduduk_admin.pdf');
    }
}
