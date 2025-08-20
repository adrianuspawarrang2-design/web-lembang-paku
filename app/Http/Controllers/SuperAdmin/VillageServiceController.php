<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Admin;
use App\Models\Resident;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Layanan;

class VillageServiceController extends Controller
{
    public function index(Request $request) 
    {
        $order = $request->query('order', 'asc');

        if (!in_array($order, ['asc', 'desc'])) {
            $order = 'asc';
        }

        $services = Layanan::where('status', 'menunggu')
            ->orderBy('waktu_diserahkan', $order)
            ->paginate(10)
            ->withQueryString();

        return view('super_admin.village_service.index', compact('services', 'order'));
    }

    public function show(Layanan $service) 
    {
        $service->load('details');
        return view('super_admin.village_service.show', compact('service'));
    }

    public function approve(Request $request, Layanan $service)
    {
        $service->update([
            'status' => 'diterima',
            'waktu_diproses' => now(),
        ]);

        return redirect()->route('super_admin.service.index')->with('success', 'Permintaan layanan berhasil diterima');
    }

    public function reject(Request $request, Layanan $service)
    {
        $service->update([
            'status' => 'ditolak',
            'waktu_diproses' => now(),
        ]);

        return redirect()->route('super_admin.service.index')->with('success', 'Permintaan berhasil ditolak');
    }

    public function showApprove(Request $request)
    {
        $order = $request->query('order', 'asc');

        $services = Layanan::where('status', 'diterima')
            ->orderBy('waktu_diserahkan', $order)
            ->paginate(10)
            ->withQueryString();

        return view('super_admin.village_service.approve_list', compact('services', 'order'));
    }
    
    public function showReject(Request $request)
    {
        $order = $request->query('order', 'asc');

        $services = Layanan::where('status', 'ditolak')
            ->orderBy('waktu_diserahkan', $order)
            ->paginate(10)
            ->withQueryString();

        return view('super_admin.village_service.reject_list', compact('services', 'order'));
    }
}
