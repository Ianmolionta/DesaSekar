<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\GovernmentStructure;
use Illuminate\Http\Request;

class GovernmentStructureController extends Controller
{
    public function index()
    {
        return view('admin.government.index', ['structures' => GovernmentStructure::all()]);
    }

    public function create()
    {
        return view('admin.government.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'position' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'order' => 'required|integer',
        ]);
        GovernmentStructure::create($validated);
        return redirect()->route('admin.government.index')->with('success', 'Jabatan berhasil ditambahkan');
    }

    public function show(string $id){}

    public function edit(GovernmentStructure $government)
    {
        return view('admin.government.edit', ['gov' => $government]);
    }

    public function update(Request $request, GovernmentStructure $government)
    {
        $validated = $request->validate([
            'position' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'email' => 'nullable|email',
            'order' => 'required|integer',
        ]);
        $government->update($validated);
        return redirect()->route('admin.government.index')->with('success', 'Jabatan berhasil diperbarui');
    }

    public function destroy(GovernmentStructure $government)
    {
        $government->delete();
        return redirect()->route('admin.government.index')->with('success', 'Jabatan berhasil dihapus');
    }
}
