<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\Layanan;
use App\Models\Activity;
use App\Models\DetailLayanan;
use Illuminate\Http\Request;
use App\Models\VillageProfile;
use App\Models\GovernmentStructure;

class ServiceRequestController extends Controller
{
    public function index()
    {
        return view('service');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'service_type' => 'required|in:surat_kematian,surat_keterangan_usaha,surat_pindah_penduduk,surat_tidak_mampu',
            'applicant_national_id'   => 'required|string|max:16',
            'applicant_name'          => 'required|string|max:255',
            'applicant_address'       => 'required|string',
            'applicant_phone'         => 'required|string|max:20',
            'applicant_email'         => 'nullable|email|max:255',

            'deceased_name'           => 'required_if:service_type,surat_kematian|string|max:255',
            'deceased_date'           => 'required_if:service_type,surat_kematian|date',
            'cause_of_death'          => 'required_if:service_type,surat_kematian|string',

            'business_name'           => 'required_if:service_type,surat_keterangan_usaha|string|max:255',
            'business_address'        => 'required_if:service_type,surat_keterangan_usaha|string',
            'business_type'           => 'required_if:service_type,surat_keterangan_usaha|string|max:255',

            'destination_address'     => 'required_if:service_type,surat_pindah_penduduk|string',
            'relocation_date'         => 'required_if:service_type,surat_pindah_penduduk|date', 

            'jenis_kelamin'           => 'required_if:service_type,surat_tidak_mampu|in:Laki-Laki,Perempuan',
            'tempat_lahir'           => 'required_if:service_type,surat_tidak_mampu|string|max:100',
            'tanggal_lahir'          => 'required_if:service_type,surat_tidak_mampu|date|date_format:Y-m-d',
            'agama'                  => 'required_if:service_type,surat_tidak_mampu|in:Kristen,Katolik,Islam,Hindu,Buddha,Konghucu',
            'pekerjaan'              => 'required_if:service_type,surat_tidak_mampu|string|max:100',
            'rt_rw' => [
                'required_if:service_type,surat_tidak_mampu',
                'regex:/^(-\/-|\\d{3}\/\\d{3})$/'
            ],
            'dusun'                  => 'required_if:service_type,surat_tidak_mampu|string|max:100',
        ]);

        $service = Layanan::create([
            'jenis_layanan'   => $validatedData['service_type'],
            'nik_pemohon'     => $validatedData['applicant_national_id'],
            'nama_pemohon'    => $validatedData['applicant_name'],
            'alamat_pemohon'  => $validatedData['applicant_address'],
            'no_hp_pemohon'   => $validatedData['applicant_phone'],
            'email_pemohon'   => $validatedData['applicant_email'] ?? null,
            'waktu_diserahkan' => now(),
        ]);

        // Simpan detail berdasarkan jenis layanan
        $detailKeys = [];
        switch ($validatedData['service_type']) {
            case 'surat_kematian':
                $detailKeys = [
                    'deceased_name' => $validatedData['deceased_name'],
                    'deceased_date' => $validatedData['deceased_date'],
                    'cause_of_death' => $validatedData['cause_of_death'],
                ];
                break;

            case 'surat_keterangan_usaha':
                $detailKeys = [
                    'business_name' => $validatedData['business_name'],
                    'business_address' => $validatedData['business_address'],
                    'business_type' => $validatedData['business_type'],
                ];
                break;

            case 'surat_pindah_penduduk':
                $detailKeys = [
                    'destination_address' => $validatedData['destination_address'],
                    'relocation_date' => $validatedData['relocation_date'],
                ];
                break;

            case 'surat_tidak_mampu':
                $detailKeys = [
                    'jenis_kelamin' => $validatedData['jenis_kelamin'],
                    'tempat_lahir' => $validatedData['tempat_lahir'], 
                    'tanggal_lahir' => $validatedData['tanggal_lahir'],
                    'agama' => $validatedData['agama'], 
                    'pekerjaan' => $validatedData['pekerjaan'],
                    'rt_rw' => $validatedData['rt_rw'], 
                    'dusun' => $validatedData['dusun'], 
                ];
                break;
        }

        foreach ($detailKeys as $key => $value) {
            DetailLayanan::create([
                'id_layanan' => $service->id,
                'kata_kunci' => $key,
                'nilai' => $value,
            ]);
        }

        return redirect()->route('service.index')->with('success', 'Pengajuan layanan Anda berhasil terkirim!');
    }
}
