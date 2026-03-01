<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\VillageData;
use Illuminate\Http\Request;

class VillageDataController extends Controller
{
    public function edit()
    {
        $data = VillageData::first() ?? new VillageData();
        return view('admin.village-data.form', ['data' => $data]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'village_name' => 'required|string|max:255',
            'district' => 'required|string|max:255',
            'regency' => 'required|string|max:255',
            'province' => 'required|string|max:255',
            'postal_code' => 'nullable|string|max:10',
            'population' => 'nullable|integer|min:0',
            'number_of_households' => 'nullable|integer|min:0',
            'number_of_hamlets' => 'nullable|integer|min:0',
            'head_village_name' => 'nullable|string|max:255',
            'established_year' => 'nullable|integer|min:1000|max:9999',
            'description' => 'nullable|string',
        ], [
            'established_year.min' => 'Tahun berdiri minimal 1000',
            'established_year.max' => 'Tahun berdiri maksimal 9999',
            'established_year.integer' => 'Tahun berdiri harus berupa angka',
        ]);

        $data = VillageData::first();
        if (!$data) {
            $data = VillageData::create($validated);
        } else {
            $data->update($validated);
        }

        return redirect()->route('admin.village-data.edit')->with('success', 'Data desa berhasil disimpan');
    }
}
