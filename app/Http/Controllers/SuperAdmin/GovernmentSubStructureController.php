<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Models\StrukturPemerintahan;
use App\Http\Controllers\Controller;
use App\Models\SubStrukturPemerintahan;
use Illuminate\Support\Facades\Storage;

class GovernmentSubStructureController extends Controller
{
    public function index($structure_id)
    {
        $mainStructure = StrukturPemerintahan::with(['subStructures' => function($query) {
            $query->orderBy('posisi', 'asc')
                  ->orderBy('created_at', 'desc');
        }])->findOrFail($structure_id);
            
        return view('super_admin.government_sub_structure.index', [
            'mainStructure' => $mainStructure,
            'subStructures' => $mainStructure->subStructures
        ]);
    }
    
    public function create($structure_id)
    {
        $mainStructure = StrukturPemerintahan::findOrFail($structure_id);
        return view('super_admin.government_sub_structure.create', compact('mainStructure'));
    }

    public function store(Request $request, $structure_id)
    {
        try {
            $validatedData = $request->validate([
                'jabatan' => 'required|string|max:255',
                'nama' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'posisi' => 'required|integer|min:1'
            ]);

            $validatedData['id_struktur_pemerintahan'] = $structure_id;

            if ($request->hasFile('foto')) {
                $photoPath = $request->file('foto')->store('government-photos', 'public');
                $validatedData['foto'] = $photoPath;
            }

            SubStrukturPemerintahan::create($validatedData);

            return redirect()->route('super_admin.government_sub_structure.index', $structure_id)
                ->with('success', 'Sub struktur berhasil ditambahkan');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menambahkan sub struktur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function edit(SubStrukturPemerintahan $sub_structure)
    {
        return view('super_admin.government_sub_structure.edit', [
            'sub' => $sub_structure,
            'mainStructure' => $sub_structure->governmentStructure
        ]);
    }

    public function update(Request $request, SubStrukturPemerintahan $sub_structure)
    {
        try {
            $validatedData = $request->validate([
                'jabatan' => 'required|string|max:255',
                'nama' => 'required|string|max:255',
                'deskripsi' => 'required|string',
                'foto' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
                'posisi' => 'required|integer|min:1'
            ]);

            if ($request->hasFile('foto')) {
                if ($sub_structure->foto) {
                    Storage::delete('public/' . $sub_structure->foto);
                }
                
                $photoPath = $request->file('foto')->store('government-photos', 'public');
                $validatedData['foto'] = $photoPath;
            }

            $sub_structure->update($validatedData);

            return redirect()->route('super_admin.government_sub_structure.index', $sub_structure->governmentStructure->id)
                ->with('success', 'Sub struktur berhasil diperbarui');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal memperbarui sub struktur: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(SubStrukturPemerintahan $sub_structure)
    {
        try {
            $mainStructureId = $sub_structure->governmentStructure->id;
            
            if ($sub_structure->foto) {
                Storage::delete('public/' . $sub_structure->foto);
            }
            
            $sub_structure->delete();

            return redirect()->route('super_admin.government_sub_structure.index', $mainStructureId)
                ->with('success', 'Sub struktur berhasil dihapus');

        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Gagal menghapus sub struktur: ' . $e->getMessage());
        }
    }
}