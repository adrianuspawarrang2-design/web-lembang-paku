<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\StrukturPemerintahan;
use Illuminate\Support\Facades\Storage;

class GovernmentStructureController extends Controller
{
    public function index()
    {
        $structures = StrukturPemerintahan::orderBy('posisi')->get();
        return view('super_admin.government_structure.index', compact('structures'));
    }

    public function create()
    {
        return view('super_admin.government_structure.create');
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'jabatan' => 'required',
                'nama' => 'required',
                'deskripsi' => 'required',
                'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
                'posisi' => 'required|integer',
            ]);

            if ($request->file('foto')) {
                $photoPath = $request->file('foto')->store('government-photos', 'public');
                $validatedData['foto'] = $photoPath;
            }

            StrukturPemerintahan::create($validatedData);

            return redirect()->route('super_admin.government_structure.index')->with('success', 'Struktur organisasi berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.government_structure.index')->with('error', 'Gagal menambahkan struktur organisasi: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $structure = StrukturPemerintahan::findOrFail($id);
        return view('super_admin.government_structure.edit', compact('structure'));
    }

    public function update(Request $request, $id)
    {
        try {
            $structure = StrukturPemerintahan::findOrFail($id);

            $validatedData = $request->validate([
                'jabatan' => 'required',
                'nama' => 'required',
                'deskripsi' => 'required',
                'foto' => 'image|mimes:jpeg,png,jpg|max:2048',
                'posisi' => 'required|integer',
            ]);

            if ($request->file('foto')) {
                if ($structure->foto) {
                    Storage::delete($structure->foto);
                }
                $photoPath = $request->file('foto')->store('government-photos', 'public');
                $validatedData['foto'] = $photoPath;
            }

            $structure->update($validatedData);

            return redirect()->route('super_admin.government_structure.index')->with('success', 'Struktur organisasi berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.government_structure.index')->with('error', 'Gagal memperbarui struktur organisasi: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $structure = StrukturPemerintahan::findOrFail($id);
            if ($structure->foto) {
                Storage::delete($structure->foto);
            }
            $structure->delete();

            return redirect()->route('super_admin.government_structure.index')->with('success', 'Struktur organisasi berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.government_structure.index')->with('error', 'Gagal menghapus struktur organisasi: ' . $e->getMessage());
        }
    }
}