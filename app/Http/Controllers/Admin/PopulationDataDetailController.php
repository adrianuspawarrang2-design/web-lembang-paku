<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Penduduk;
use App\Models\KartuKeluarga;
use Illuminate\Http\Request;
use App\Models\RiwayatPenduduk;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redis;
use Illuminate\Contracts\Support\ValidatedData;

class PopulationDataDetailController extends Controller
{
    public function index(KartuKeluarga $household) 
    {
        $residents = Penduduk::where('id_kartu_keluarga', $household->id)->get();

        return view('admin.population_data_detail.index', compact('residents', 'household'));
    }

    public function store(Request $request, KartuKeluarga $household)
{
    $validatedData = $request->validate([
        'nama_lengkap' => ['required', 'string'],
        'nik' => ['required', 'string', 'unique:penduduk,nik'],
        'tempat_lahir' => ['required', 'string'],
        'tanggal_lahir' => ['required','date_format:d/m/Y'],
        'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
        'status_hubungan' => ['required', 'in:kepala_keluarga,suami/istri,anak,lainnya'],
        'agama' => ['required', 'string'],
        'pendidikan' => ['required', 'string'],
        'pekerjaan' => ['required', 'string'],
        'nama_lengkap_ayah' => ['required', 'string'],
        'nama_lengkap_ibu' => ['required', 'string'],
    ]);

    // Ubah format tanggal lahir ke Y-m-d
    $validatedData['tanggal_lahir'] = Carbon::createFromFormat('d/m/Y', $validatedData['tanggal_lahir'])
        ->format('Y-m-d');

    // Simpan ke tabel penduduk
    $penduduk = Penduduk::create([
        'id_admin' => Auth::id(),
        'id_kartu_keluarga' => $household->id,
        'nama_lengkap' => $validatedData['nama_lengkap'],
        'nik' => $validatedData['nik'],
        'tempat_lahir' => $validatedData['tempat_lahir'],
        'tanggal_lahir' => $validatedData['tanggal_lahir'],
        'jenis_kelamin' => $validatedData['jenis_kelamin'],
        'status_hubungan' => $validatedData['status_hubungan'],
        'agama' => $validatedData['agama'],
        'pendidikan' => $validatedData['pendidikan'],
        'pekerjaan' => $validatedData['pekerjaan'],
        'nama_lengkap_ayah' => $validatedData['nama_lengkap_ayah'],
        'nama_lengkap_ibu' => $validatedData['nama_lengkap_ibu'],
    ]);

    // Simpan juga ke riwayat_penduduk
    RiwayatPenduduk::create([
        'id_penduduk' => $penduduk->id,
        'id_admin' => Auth::id(),
        'id_kartu_keluarga' => $household->id,
        'nama_lengkap' => $validatedData['nama_lengkap'],
        'nik' => $validatedData['nik'],
        'tempat_lahir' => $validatedData['tempat_lahir'],
        'tanggal_lahir' => $validatedData['tanggal_lahir'],
        'jenis_kelamin' => $validatedData['jenis_kelamin'],
        'status_hubungan' => $validatedData['status_hubungan'],
        'agama' => $validatedData['agama'],
        'pendidikan' => $validatedData['pendidikan'],
        'pekerjaan' => $validatedData['pekerjaan'],
        'nama_lengkap_ayah' => $validatedData['nama_lengkap_ayah'],
        'nama_lengkap_ibu' => $validatedData['nama_lengkap_ibu'],
    ]);

    return redirect()->route('admin.population_data_detail.index', $household->id)
        ->with('success', 'Data perorangan berhasil ditambahkan.');
}
    

    public function update(Request $request, Penduduk $resident)
    {
        $validatedData = $request->validate([
            'nama_lengkap' => ['required', 'string'],
            'nik' => ['required', 'string', 'unique:penduduk,nik,' . $resident->id],
            'tempat_lahir' => ['required', 'string'],
            'tanggal_lahir' => ['required', 'date'], 
            'jenis_kelamin' => ['required', 'in:laki_laki,perempuan'],
            'status_hubungan' => ['required', 'in:kepala_keluarga,suami/istri,anak,lainnya'],
            'agama' => ['required', 'string'],
            'pendidikan' => ['required', 'string'],
            'pekerjaan' => ['required', 'string'],
            'nama_lengkap_ayah' => ['required', 'string'],
            'nama_lengkap_ibu' => ['required', 'string'],
        ]);

        $resident->update($validatedData);

        return redirect()->route('admin.population_data_detail.index', $resident->id_kartu_keluarga)->with('success', 'Data perorangan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $resident = Penduduk::findOrFail($id);

        $resident->delete();

        return redirect()->route('admin.population_data_detail.index', $resident->id_kartu_keluarga)->with('success', 'Data perorangan berhasil dihapus.');
    }
}
