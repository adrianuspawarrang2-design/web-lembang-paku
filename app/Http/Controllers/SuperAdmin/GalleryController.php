<?php

namespace App\Http\Controllers\SuperAdmin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Galeri;
use Illuminate\Support\Facades\Storage;

class GalleryController extends Controller
{
    public function index()
    {
        $galleries = Galeri::latest()->get();
        return view('super_admin.gallery.index', compact('galleries'));
    }

    public function create()
    {
        return view('super_admin.gallery.create');
    }

    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'judul' => 'required',
                'deskripsi' => 'nullable',
                'gambar' => 'required|image|mimes:jpeg,png,jpg|max:2048',
                'tanggal_acara' => 'nullable|date'
            ]);

            if ($request->file('gambar')) {
                $imagePath = $request->file('gambar')->store('gallery-images', 'public');
                $validatedData['gambar'] = $imagePath;
            }

            if ($request->tanggal_acara) {
                $validatedData['tanggal_acara'] = \Carbon\Carbon::parse($request->tanggal_acara);
            }

            Galeri::create($validatedData);

            return redirect()->route('super_admin.gallery_index')->with('success', 'Galeri berhasil ditambahkan');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.gallery_index')->with('error', 'Gagal menambahkan gallery: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $gallery = Galeri::findOrFail($id);
        return view('super_admin.gallery.edit', compact('gallery'));
    }

    public function update(Request $request, $id)
    {
        try {
            $gallery = Galeri::findOrFail($id);

            $validatedData = $request->validate([
                'judul' => 'required',
                'deskripsi' => 'nullable',
                'gambar' => 'image|mimes:jpeg,png,jpg|max:2048',
                'tanggal_acara' => 'nullable|date'
            ]);

            if ($request->file('gambar')) {
                if ($gallery->gambar) {
                    Storage::delete($gallery->gambar);
                }
                $imagePath = $request->file('gambar')->store('gallery-images', 'public');
                $validatedData['gambar'] = $imagePath;
            }

            if ($request->tanggal_acara) {
                $validatedData['tanggal_acara'] = \Carbon\Carbon::parse($request->tanggal_acara);
            }

            $gallery->update($validatedData);

            return redirect()->route('super_admin.gallery_index')->with('success', 'Galeri berhasil diperbarui');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.gallery_index')->with('error', 'Gagal memperbarui gallery: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        try {
            $gallery = Galeri::findOrFail($id);
            if ($gallery->gambar) {
                Storage::delete($gallery->gambar);
            }
            $gallery->delete();

            return redirect()->route('super_admin.gallery_index')->with('success', 'Galeri berhasil dihapus');
        } catch (\Exception $e) {
            return redirect()->route('super_admin.gallery_index')->with('error', 'Gagal menghapus gallery: ' . $e->getMessage());
        }
    }
}