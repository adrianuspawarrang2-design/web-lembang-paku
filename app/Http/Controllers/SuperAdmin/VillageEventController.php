<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Aktivitas;
use Illuminate\Http\Request;
use App\Models\JadwalAktivitas;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;

class VillageEventController extends Controller
{
    public function index()
    {
        $activities = Aktivitas::where('jenis', 'kegiatan')->get();
        return view('super_admin.village_event.index', compact('activities'));
    }

    public function create()
    {
        return view('super_admin.village_event.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:kegiatan,strategi,program',
            'jadwal' => 'required|array|min:1',
            'jadwal.*' => 'required|date'
        ]);

        if ($request->hasFile('gambar')) {
            $validatedData['gambar'] = $request->file('gambar')
                                       ->store('activities', 'public');
        }

        $activity = Aktivitas::create($validatedData);
        
        foreach ($validatedData['jadwal'] as $jadwalTanggal) {
            $activity->schedules()->create([
                'jadwal' => $jadwalTanggal,
            ]);
        }

        return redirect()->route('super_admin.village_event.index')
            ->with('success', 'Kegiatan beserta jadwal berhasil ditambahkan');
    }

    public function edit($id)
    {
        $activity = Aktivitas::findOrFail($id);
        return view('super_admin.village_event.edit', compact('activity'));
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'judul' => 'required|string|max:255',
            'deskripsi' => 'required',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'jenis' => 'required|in:kegiatan,strategi,program',
            'schedules' => 'required|array|min:1',
            'schedules.*.jadwal' => 'required|date',
            'schedules.*.id' => 'sometimes|exists:jadwal_aktivitas,id'
        ]);

        $activity = Aktivitas::findOrFail($id);

        if ($request->hasFile('gambar')) {
            if ($activity->gambar) {
                Storage::disk('public')->delete($activity->gambar);
            }
            $path = $request->file('gambar')->store('activities', 'public');
            $validatedData['gambar'] = $path;
        }

        $activity->update($validatedData);

        $existingScheduleIds = [];
        foreach ($request->schedules as $schedule) {
            if (isset($schedule['id'])) {
                $existingSchedule = JadwalAktivitas::find($schedule['id']);
                if ($existingSchedule) {
                    $existingSchedule->update(['jadwal' => $schedule['jadwal']]);
                    $existingScheduleIds[] = $existingSchedule->id;
                }
            } else {
                $newSchedule = $activity->schedules()->create([
                    'jadwal' => $schedule['jadwal']
                ]);
                $existingScheduleIds[] = $newSchedule->id;
            }
        }

        $activity->schedules()->whereNotIn('id', $existingScheduleIds)->delete();

        return redirect()->route('super_admin.village_event.index')
            ->with('success', 'Kegiatan beserta jadwal berhasil diperbarui');
    }

    public function destroy($id)
    {
        $activity = Aktivitas::findOrFail($id);
        $activity->delete();

        return redirect()->route('super_admin.village_event.index')->with('success', 'Kegiatan berhasil dihapus');
    }
}
