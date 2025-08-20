<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Gallery;
use App\Models\Activity;
use App\Models\Resident;
use App\Models\Household;
use Illuminate\Http\Request;
use App\Models\VillageProfile;
use App\Models\StrukturPemerintahan;
use App\Models\GovernmentSubStructure;

class GovernmentController extends Controller
{
    public function index()
    {
        $structures = StrukturPemerintahan::orderBy('posisi', 'asc')->get();
       
        return view('government_structure', compact('structures'));
    }

    public function detail(StrukturPemerintahan $structure)
    {
        $mainStructure = $structure->load('subStructures');

        return view('government_structure_show', compact('mainStructure'));
    }
}
