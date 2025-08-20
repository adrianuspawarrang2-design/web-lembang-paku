<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Admin;
use App\Models\Galeri;
use App\Models\Penduduk;
use App\Models\Aktivitas;
use App\Models\ProfilDesa;
use Illuminate\Http\Request;
use App\Models\KartuKeluarga;
use App\Models\VillageProfile;
use App\Models\StrukturPemerintahan;

class LandingPageController extends Controller
{
    public function index()
    {
        $profile = ProfilDesa::first();

        $jumlahDusun = Admin::where('role', 'admin')->count();
        $jumlahKk = KartuKeluarga::count();
        $jumlahPenduduk = Penduduk::count();

        $structures = StrukturPemerintahan::orderBy('posisi', 'asc')->get();

        $activities = Aktivitas::where('jenis', 'kegiatan')->orderBy('tanggal_mulai', 'desc')->paginate(3);

        $programs = Aktivitas::whereIn('jenis', ['program', 'strategi'])->orderBy('tanggal_mulai', 'desc')->paginate(3);

        $galleries = Galeri::orderBy('tanggal_acara', 'desc')
                        ->limit(3)
                        ->get();

        $heroImages = [];
        if ($profile && ! empty($profile->gambar)) {
            $heroImages = json_decode($profile->gambar, true) ?: [];
        }

        return view('welcome', compact(
            'profile',
            'jumlahDusun',
            'jumlahKk',
            'jumlahPenduduk',
            'structures',
            'activities',
            'programs',
            'galleries',
            'heroImages'
        ));
    }

    public function loadMoreActivities(Request $request)
    {
        $page = $request->query('page', 1);
        
        $activities = Aktivitas::where('jenis', 'kegiatan')
                        ->orderBy('tanggal_mulai', 'desc')
                        ->offset(($page - 1) * 3)
                        ->limit(3)
                        ->get();

                        $result = $activities->map(function($activity) {
                            return [
                                'id' => $activity->id,
                                'judul' => $activity->judul,
                                'deskripsi' => $activity->deskripsi,
                                'gambar' => $activity->gambar,
                                'formatted_start_date' => $activity->tanggal_mulai 
                                    ? Carbon::parse($activity->tanggal_mulai)->format('d M Y') 
                                    : null,
                                'formatted_end_date' => $activity->tanggal_selesai 
                                    ? Carbon::parse($activity->tanggal_selesai)->format('d M Y') 
                                    : null,
                                'created_at' => $activity->created_at ? $activity->created_at->diffForHumans() : null,
                            ];
                        });
        
        return response()->json($result);
    }
    
    public function loadMorePrograms(Request $request)
    {
        $page = $request->query('page', 1);
        
        $programs = Aktivitas::whereIn('jenis', ['program', 'strategi'])
                        ->orderBy('tanggal_mulai', 'desc')
                        ->offset(($page - 1) * 3)
                        ->limit(3)
                        ->get();

                        $result = $programs->map(function($activity) {
                            return [
                                'id' => $activity->id,
                                'judul' => $activity->judul,
                                'deskripsi' => $activity->deskripsi,
                                'gambar' => $activity->gambar,
                                'formatted_start_date' => $activity->tanggal_mulai 
                                    ? Carbon::parse($activity->tanggal_mulai)->format('d M Y') 
                                    : null,
                                'formatted_end_date' => $activity->tanggal_selesai 
                                    ? Carbon::parse($activity->tanggal_selesai)->format('d M Y') 
                                    : null,
                                'created_at' => $activity->created_at ? $activity->created_at->diffForHumans() : null,
                            ];
                        });
        
        return response()->json($result);
    }

    public function governmentStructure()
    {
        $structures = StrukturPemerintahan::orderBy('posisi', 'asc')->get();
        return view('government_structure', compact('structures'));
    }

    public function gallery() 
    {
        $galleries = Galeri::all();

        return view('gallery', compact('galleries'));
    }
}
