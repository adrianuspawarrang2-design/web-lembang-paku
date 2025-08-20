<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Admin;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use App\Models\RiwayatKematian;
use App\Models\PindahPenduduk;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class DashboardSuperAdminController extends Controller
{
    public function index(Request $request)
    {
        $residents = Penduduk::with('household')
            ->when($request->admin_id, function ($query) use ($request) {
                $query->where('id_admin', $request->admin_id);
            })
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

        $admins = Admin::where('role', 'admin')->get();

        $jumlahDusun = Admin::where('role', 'admin')->count();
        $jumlahKk = KartuKeluarga::count();
        $jumlahPenduduk = Penduduk::count();
        $jumlahPendudukPindah = PindahPenduduk::count();
        $jumlahPendudukMeninggal = RiwayatKematian::count();

        return view('super_admin.dashboard', compact(
            'residents',
            'admins',
            'jumlahDusun',
            'jumlahKk',
            'jumlahPenduduk',
            'jumlahPendudukPindah',
            'jumlahPendudukMeninggal'
        ));
    }

    public function detail($id)
    {
        $detail = Penduduk::with(['movements', 'death'])->findOrFail($id);
        return view('super_admin.resident_detail', compact('detail'));
    }

    public function moveResident(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $resident = Penduduk::findOrFail($id);

            PindahPenduduk::create([
                'id_penduduk' => $resident->id,
                'id_admin' => $resident->id_admin,
                'id_kartu_keluarga' => $resident->id_kartu_keluarga,
                'nama_lengkap' => $resident->nama_lengkap,
                'nik' => $resident->nik,
                'tempat_lahir' => $resident->tempat_lahir,
                'tanggal_lahir' => $resident->tanggal_lahir,
                'jenis_kelamin' => $resident->jenis_kelamin,
                'status_hubungan' => $resident->status_hubungan,
                'agama' => $resident->agama,
                'pendidikan' => $resident->pendidikan,
                'pekerjaan' => $resident->pekerjaan,
                'nama_lengkap_ayah' => $resident->nama_lengkap_ayah,
                'nama_lengkap_ibu' => $resident->nama_lengkap_ibu,
                'tanggal_pindah' => $request->tanggal_pindah,
                'alamat_baru' => $request->alamat_baru,
                'alasan_pindah' => $request->alasan_pindah
            ]);

            $resident->delete();
        });

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Data penduduk berhasil dipindahkan ke arsip pindah');
    }

    public function markDeceased(Request $request, $id)
    {
        DB::transaction(function () use ($request, $id) {
            $resident = Penduduk::findOrFail($id);

            RiwayatKematian::create([
                'id_penduduk' => $resident->id,
                'id_admin' => $resident->id_admin,
                'id_kartu_keluarga' => $resident->id_kartu_keluarga,
                'nama_lengkap' => $resident->nama_lengkap,
                'nik' => $resident->nik,
                'tempat_lahir' => $resident->tempat_lahir,
                'tanggal_lahir' => $resident->tanggal_lahir,
                'jenis_kelamin' => $resident->jenis_kelamin,
                'status_hubungan' => $resident->status_hubungan,
                'agama' => $resident->agama,
                'pendidikan' => $resident->pendidikan,
                'pekerjaan' => $resident->pekerjaan,
                'nama_lengkap_ayah' => $resident->nama_lengkap_ayah,
                'nama_lengkap_ibu' => $resident->nama_lengkap_ibu,
                'tanggal_meninggal' => $request->tanggal_meninggal,
                'tempat_meninggal' => $request->tempat_meninggal,
                'penyebab_kematian' => $request->penyebab_kematian
            ]);

            $resident->delete();
        });

        return redirect()->route('super_admin.dashboard')
            ->with('success', 'Data penduduk berhasil dipindahkan ke arsip meninggal');
    }

    public function residentMove()
    {
        $residentMoves = PindahPenduduk::all();

        return view('super_admin.resident_movement', compact('residentMoves'));
    }

    public function residentDeath()
    {
        $residentDeaths = RiwayatKematian::all();

        return view('super_admin.resident_death', compact('residentDeaths'));
    }
}
