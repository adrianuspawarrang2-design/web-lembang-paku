<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\KartuKeluarga;
use Illuminate\Support\Facades\Auth;

class PopulationDataController extends Controller
{
    public function index() 
    {
        $admin = Auth::user();
        $households = KartuKeluarga::where('id_admin', $admin->id)->get();

        return view('admin.population_data.index', compact('households'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_kartu_keluarga' => ['required', 'string', 'unique:kartu_keluarga,nomor_kartu_keluarga'],
            'alamat' => ['required', 'string'],
        ]);

        $admin = Auth::user();

        KartuKeluarga::create([
            'id_admin' => $admin->id,
            'nomor_kartu_keluarga' => $validatedData['nomor_kartu_keluarga'],
            'alamat' => $validatedData['alamat'],
        ]);

        return redirect()->route('admin.population_data.index')
            ->with('success', 'Kartu Keluarga berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $admin = Auth::user();

        // pastikan hanya bisa update data miliknya
        $household = KartuKeluarga::where('id_admin', $admin->id)->findOrFail($id);

        $validatedData = $request->validate([
            'nomor_kartu_keluarga' => ['required', 'string', 'unique:kartu_keluarga,nomor_kartu_keluarga,'.$household->id],
            'alamat' => ['required', 'string'],  
        ]);

        $household->update($validatedData);

        return redirect()->route('admin.population_data.index')
            ->with('success', 'Kartu Keluarga berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $admin = Auth::user();

        // pastikan hanya bisa hapus data miliknya
        $household = KartuKeluarga::where('id_admin', $admin->id)->findOrFail($id);

        $household->delete();

        return redirect()->route('admin.population_data.index')
            ->with('success', 'Kartu Keluarga berhasil dihapus.');
    }
}
