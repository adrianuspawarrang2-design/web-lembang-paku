<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Household;
use App\Models\Penduduk;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;

class DashboardAdminController extends Controller
{
    public function index(Request $request)
    {
        $admin = Auth::user(); // Ambil data admin yang login

        $residents = Penduduk::with('household')
            ->where('id_admin', $admin->id) // 🔒 Filter hanya data milik admin yang login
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
            ->groupBy('id_kartu_keluarga'); // ⬅️ Grup berdasarkan kartu keluarga

        return view('admin.dashboard', compact('residents'));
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
