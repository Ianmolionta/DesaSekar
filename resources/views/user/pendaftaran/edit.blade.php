@extends('layouts.app')
@section('title','Edit Pendaftaran')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">✏️ Edit Pendaftaran</h1>
        <p class="text-gray-600 mb-6">Perbarui data pendaftaran Anda</p>

        @if ($errors->any())
            <div class="mb-6 bg-red-100 text-red-700 p-4 rounded-lg border border-red-300">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-lg border border-green-300">
                ✓ {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('pendaftaran.update') }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Lengkap -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Lengkap</label>
                <input type="text" name="name" value="{{ old('name', auth()->user()->name) }}" 
                       placeholder="Masukkan nama lengkap"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- NIK -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">NIK (Nomor Identitas Kependudukan)</label>
                <input type="text" name="nik" value="{{ old('nik') }}" 
                       placeholder="Masukkan 16 digit NIK" pattern="[0-9]{16}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('nik') border-red-500 @enderror">
                @error('nik') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- No. KK -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Kartu Keluarga</label>
                <input type="text" name="kk_number" value="{{ old('kk_number') }}" 
                       placeholder="Masukkan 16 digit nomor KK" pattern="[0-9]{16}"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('kk_number') border-red-500 @enderror">
                @error('kk_number') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Alamat -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Alamat Lengkap</label>
                <textarea name="address" rows="4" placeholder="Masukkan alamat lengkap"
                          class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('address') border-red-500 @enderror">{{ old('address') }}</textarea>
                @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- No. Telepon -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" 
                       placeholder="Masukkan nomor telepon (082xxx...)"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror">
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Pekerjaan -->
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pekerjaan</label>
                <input type="text" name="occupation" value="{{ old('occupation') }}" 
                       placeholder="Masukkan pekerjaan"
                       class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('occupation') border-red-500 @enderror">
                @error('occupation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <!-- Tombol -->
            <div class="flex gap-4 pt-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 font-semibold">
                    💾 Simpan Perubahan
                </button>
                <a href="{{ route('pendaftaran.status') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                    ← Kembali
                </a>
            </div>
        </form>
    </div>
</div>

@endsection
