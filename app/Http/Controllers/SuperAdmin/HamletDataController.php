<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Models\Admin;
use App\Models\Hamlet;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Auth\Events\Registered;

class HamletDataController extends Controller
{
    public function index()
    {
        $hamlets = Admin::where('role', 'admin')->get();
        return view('super_admin.hamlet_data.index', compact('hamlets'));
    }

    public function create()
    {
        return view('super_admin.hamlet_data.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:255', 'unique:'.Admin::class],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', 'in:super_admin,admin'],
        ]);

        $user = Admin::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'role' => $request->role,
        ]);

        return redirect()->route('super_admin.hamlet_data.index')->with('success', 'Data dusun berhasil dibuat.');
    }
    
    public function edit($id)
    {
        $hamlet = Admin::where('id', $id)->where('role', 'admin')->firstOrFail();
        return view('super_admin.hamlet_data.edit', compact('hamlet'));
    }

    public function update(Request $request, $id)
    {
        $hamlet = Admin::findOrFail($id);

        $validatedData = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => [
                'required', 
                'string', 
                'max:255', 
                Rule::unique('admins')->ignore($id)
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', 'in:super_admin,admin'],
        ]);

        if (!empty($validatedData['password'])) {
            $validatedData['password'] = Hash::make($validatedData['password']);
        } else {
            unset($validatedData['password']);
        }

        $hamlet->update($validatedData);

        return redirect()->route('super_admin.hamlet_data.index')->with('success', 'Data dusun berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $hamlet = Admin::findOrFail($id);

        $hamlet->delete();

        return redirect()->route('super_admin.hamlet_data.index')->with('success', 'Data dusun berhasil dihapus.');
    }
}
