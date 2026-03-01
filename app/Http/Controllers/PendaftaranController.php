<?php

namespace App\Http\Controllers;

use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class PendaftaranController extends Controller
{
    public function create()
    {
        return view('user.pendaftaran.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|digits:16',
            'kk_number' => 'nullable|digits:16',
            'address' => 'required|string',
            'phone' => 'required|string|min:10',
            'occupation' => 'nullable|string|max:255',
        ], [
            'nik.digits' => 'NIK harus 16 digit',
            'kk_number.digits' => 'Nomor KK harus 16 digit',
            'phone.min' => 'Nomor telepon minimal 10 digit',
        ]);

        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();

        if ($pendaftaran) {
            $pendaftaran->update($validated);
        } else {
            $validated['user_id'] = auth()->id();
            Pendaftaran::create($validated);
        }

        return redirect()->route('pendaftaran.status')->with('success', 'Pendaftaran berhasil disimpan. Silahkan tunggu verifikasi admin.');
    }

    public function edit()
    {
        return view('user.pendaftaran.edit');
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'name' => 'nullable|string|max:255',
            'nik' => 'nullable|digits:16',
            'kk_number' => 'nullable|digits:16',
            'address' => 'nullable|string',
            'phone' => 'nullable|string|min:10',
            'occupation' => 'nullable|string|max:255',
        ], [
            'nik.digits' => 'NIK harus 16 digit',
            'kk_number.digits' => 'Nomor KK harus 16 digit',
            'phone.min' => 'Nomor telepon minimal 10 digit',
        ]);

        $pendaftaran = Pendaftaran::where('user_id', auth()->id())->first();

        if ($pendaftaran) {
            $pendaftaran->update(array_filter($validated));
            return redirect()->route('pendaftaran.status')->with('success', 'Data pendaftaran berhasil diperbarui.');
        }

        return redirect()->route('pendaftaran.create')->with('error', 'Data pendaftaran tidak ditemukan. Silahkan daftar terlebih dahulu.');
    }

    public function status()
    {
        return view('user.pendaftaran.status');
    }
}
