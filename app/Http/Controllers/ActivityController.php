<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\Aktivitas;
use App\Models\Resident;
use App\Models\Household;
use Illuminate\Http\Request;
use App\Models\VillageProfile;
use App\Models\GovernmentStructure;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Aktivitas::orderBy('tanggal_mulai', 'desc')->get();

        return view('activity', compact('activities'));
    }


    public function show(Aktivitas $activity)
    {
        return view('activity_show', [
            'activity' => $activity,
            'relatedActivities' => Aktivitas::where('id', '!=', $activity->id)
                ->latest()
                ->take(3)
                ->get()
        ]);
    }
}
