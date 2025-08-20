<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Models\ProfilDesa;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class ManageVillageProfileController extends Controller
{
    public function index()
    {
        $profile = ProfilDesa::first();
        return view('super_admin.village_profile.index', compact('profile'));
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'sejarah' => 'required',
                'visi' => 'required',
                'misi' => 'required',
                'gambar' => 'nullable|array',
                'gambar.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048'
            ]);

            if ($request->hasFile('gambar')) {
                $images = [];
                foreach ($request->file('gambar') as $image) {
                    try {
                        $path = $image->store('gambar', 'public');
                        $images[] = $path;
                    } catch (\Exception $e) {
                        throw new \Exception('Gagal upload gambar: ' . $e->getMessage());
                    }
                }
                $validatedData['gambar'] = json_encode($images);
            }

            $profile = ProfilDesa::first();
            
            if (!$profile) {
                $profile = ProfilDesa::create($validatedData);
                return redirect()->route('super_admin.manage_village_profile.index')->with('success', 'Profil desa berhasil dibuat');
            } else {
                return redirect()->route('super_admin.manage_village_profile.index')->with('error', 'Profil desa sudah dibuat. Silakan edit data yang sudah ada.');
            }
        } catch (\Exception $e) {
            return redirect()->route('super_admin.manage_village_profile.index')->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        try {
            $profile = ProfilDesa::findOrFail($id);
            return view('super_admin.village_profile.edit', compact('profile'));
        } catch (\Exception $e) {
            return redirect()->route('super_admin.manage_village_profile.index')->with('error', 'Profil desa tidak ditemukan');
        }
    }

    public function update(Request $request, $id)
    {
        try {
            $validatedData = $request->validate([
                'sejarah' => 'required',
                'visi' => 'required',
                'misi' => 'required',
                'gambar' => 'nullable|array',
                'gambar.*' => 'image|mimes:jpeg,png,jpg,gif|max:5120',
                'deleted_images' => 'nullable|string',
            ]);

            $profile = ProfilDesa::findOrFail($id);
            $existingImages = json_decode($profile->gambar, true) ?? [];

            if ($request->filled('deleted_images')) {
                $deletedIndexes = json_decode($request->deleted_images, true);

                rsort($deletedIndexes); 
                foreach ($deletedIndexes as $index) {
                    if (isset($existingImages[$index])) {
                        Storage::disk('public')->delete($existingImages[$index]);
                        array_splice($existingImages, $index, 1);
                    }
                }
            }

            if ($request->hasFile('gambar')) {
                $newImages = [];
                foreach ($request->file('gambar') as $image) {
                    $path = $image->store('gambar', 'public');
                    $newImages[] = $path;
                }
                $existingImages = array_merge($existingImages, $newImages);
            }

            $validatedData['gambar'] = !empty($existingImages) ? json_encode($existingImages) : null;

            $profile->update($validatedData);

            return redirect()->route('super_admin.manage_village_profile.index')
                ->with('success', 'Profil desa berhasil diperbarui');
                
        } catch (\Exception $e) {
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }
}