<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Potential;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PotentialController extends Controller
{
    public function index()
    {
        return view('admin.potentials.index', ['potentials' => Potential::latest()->get()]);
    }

    public function create()
    {
        return view('admin.potentials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'supporting_potentials' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_active' => 'nullable|in:0,1',
        ], [
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 5MB',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('potentials', 'public');
            $validated['image_url'] = $path;
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        Potential::create($validated);
        return redirect()->route('admin.potentials.index')->with('success', 'Potensi berhasil ditambahkan');
    }

    public function show(string $id){}

    public function edit(Potential $potential)
    {
        return view('admin.potentials.edit', ['potential' => $potential]);
    }

    public function update(Request $request, Potential $potential)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'category' => 'required|string|max:255',
            'supporting_potentials' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_active' => 'nullable|in:0,1',
        ], [
            'image.image' => 'File harus berupa gambar',
            'image.mimes' => 'Format gambar harus jpeg, png, jpg, gif, atau webp',
            'image.max' => 'Ukuran gambar maksimal 5MB',
        ]);

        // Handle file upload
        if ($request->hasFile('image')) {
            // Hapus file lama
            if ($potential->image_url && Storage::disk('public')->exists($potential->image_url)) {
                Storage::disk('public')->delete($potential->image_url);
            }
            $path = $request->file('image')->store('potentials', 'public');
            $validated['image_url'] = $path;
        }

        $validated['is_active'] = (bool) ($validated['is_active'] ?? false);
        $potential->update($validated);
        return redirect()->route('admin.potentials.index')->with('success', 'Potensi berhasil diperbarui');
    }

    public function destroy(Potential $potential)
    {
        // Hapus file gambar
        if ($potential->image_url && Storage::disk('public')->exists($potential->image_url)) {
            Storage::disk('public')->delete($potential->image_url);
        }
        $potential->delete();
        return redirect()->route('admin.potentials.index')->with('success', 'Potensi berhasil dihapus');
    }
}
