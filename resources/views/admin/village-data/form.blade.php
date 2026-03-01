@extends('layouts.admin')
@section('title', 'Data Umum Desa')

@section('content')

<div class="max-w-5xl space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-3xl font-serif font-bold text-white">
            📝 Data Umum Desa
        </h1>
        <p class="text-gray-400 mt-2 text-sm">
            Kelola informasi identitas dan kependudukan desa
        </p>
    </div>

    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-400/30 
                    text-emerald-300 p-4 rounded-xl backdrop-blur-md">
            ✓ {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-500/10 border border-red-400/30 
                    text-red-300 p-4 rounded-xl backdrop-blur-md">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('admin.village-data.update') }}" 
          method="POST"
          class="bg-white/5 backdrop-blur-xl border border-white/10
                 rounded-2xl shadow-2xl shadow-cyan-500/10 
                 p-10 space-y-10">
        @csrf @method('PUT')

        <!-- IDENTITAS DESA -->
        <div class="border-b border-white/10 pb-8">
            <h2 class="text-xl font-serif font-bold text-emerald-300 mb-6">
                🏘️ Identitas Desa
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Nama Desa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Nama Desa *
                    </label>
                    <input type="text" name="village_name"
                           value="{{ old('village_name', $data->village_name ?? '') }}"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 
                                  focus:ring-emerald-500 transition
                                  @error('village_name') border-red-500 @enderror">
                    @error('village_name') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Kepala Desa -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Nama Kepala Desa
                    </label>
                    <input type="text" name="head_village_name"
                           value="{{ old('head_village_name', $data->head_village_name ?? '') }}"
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 
                                  focus:ring-cyan-500 transition
                                  @error('head_village_name') border-red-500 @enderror">
                    @error('head_village_name') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Tahun Berdiri -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Tahun Berdiri
                    </label>
                    <input type="number" name="established_year"
                           value="{{ old('established_year', $data->established_year ?? '') }}"
                           min="1000" max="9999" step="1"
                           placeholder="Contoh: 1945"
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 
                                  focus:ring-cyan-500 transition
                                  @error('established_year') border-red-500 @enderror">
                    <p class="text-xs text-gray-400 mt-1">💡 Range: 1000 - 9999</p>
                    @error('established_year') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Dusun -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Jumlah Dusun
                    </label>
                    <input type="number" name="number_of_hamlets"
                           value="{{ old('number_of_hamlets', $data->number_of_hamlets ?? 0) }}"
                           min="0"
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 
                                  focus:ring-cyan-500 transition
                                  @error('number_of_hamlets') border-red-500 @enderror">
                    @error('number_of_hamlets') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>
            </div>

            <!-- Deskripsi -->
            <div class="mt-6">
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Deskripsi Desa
                </label>
                <textarea name="description" rows="4"
                          class="w-full px-4 py-3 bg-white/5 border border-white/10
                                 rounded-xl text-white placeholder-gray-500
                                 focus:outline-none focus:ring-2 
                                 focus:ring-emerald-500 transition
                                 @error('description') border-red-500 @enderror">{{ old('description', $data->description ?? '') }}</textarea>
                @error('description') 
                    <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                @enderror
            </div>
        </div>

        <!-- LOKASI -->
        <div class="border-b border-white/10 pb-8">
            <h2 class="text-xl font-serif font-bold text-cyan-300 mb-6">
                📍 Lokasi Desa
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Provinsi -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Provinsi *
                    </label>
                    <input type="text" name="province"
                           placeholder="Contoh: Jawa Timur"
                           value="{{ old('province', $data->province ?? '') }}"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 transition
                                  @error('province') border-red-500 @enderror">
                    @error('province') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Kabupaten/Kota -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Kabupaten/Kota *
                    </label>
                    <input type="text" name="regency"
                           placeholder="Contoh: Kabupaten Lamongan"
                           value="{{ old('regency', $data->regency ?? '') }}"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 transition
                                  @error('regency') border-red-500 @enderror">
                    @error('regency') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Kecamatan -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Kecamatan *
                    </label>
                    <input type="text" name="district"
                           placeholder="Contoh: Kecamatan Karangbinangun"
                           value="{{ old('district', $data->district ?? '') }}"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 transition
                                  @error('district') border-red-500 @enderror">
                    @error('district') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Kode Pos -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Kode Pos
                    </label>
                    <input type="text" name="postal_code"
                           placeholder="Contoh: 62265"
                           value="{{ old('postal_code', $data->postal_code ?? '') }}"
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-emerald-500 transition
                                  @error('postal_code') border-red-500 @enderror">
                    @error('postal_code') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>
            </div>
        </div>

        <!-- KEPENDUDUKAN -->
        <div>
            <h2 class="text-xl font-serif font-bold text-emerald-300 mb-6">
                👥 Data Kependudukan
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <!-- Jumlah Penduduk -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Jumlah Penduduk Aktif *
                    </label>
                    <input type="number" name="population"
                           placeholder="Contoh: 5230"
                           value="{{ old('population', $data->population ?? 0) }}"
                           min="0"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-cyan-500 transition
                                  @error('population') border-red-500 @enderror">
                    @error('population') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Jumlah Kepala Keluarga -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Jumlah Kepala Keluarga *
                    </label>
                    <input type="number" name="number_of_households"
                           placeholder="Contoh: 1245"
                           value="{{ old('number_of_households', $data->number_of_households ?? 0) }}"
                           min="0"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-cyan-500 transition
                                  @error('number_of_households') border-red-500 @enderror">
                    @error('number_of_households') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>

                <!-- Jumlah UMKM -->
                <div>
                    <label class="block text-sm font-semibold text-gray-300 mb-2">
                        Jumlah UMKM *
                    </label>
                    <input type="number" name="number_of_umkm"
                           placeholder="Contoh: 87"
                           value="{{ old('number_of_umkm', $data->number_of_umkm ?? 0) }}"
                           min="0"
                           required
                           class="w-full px-4 py-3 bg-white/5 border border-white/10
                                  rounded-xl text-white placeholder-gray-500
                                  focus:outline-none focus:ring-2 focus:ring-cyan-500 transition
                                  @error('number_of_umkm') border-red-500 @enderror">
                    @error('number_of_umkm') 
                        <span class="text-red-400 text-xs mt-1 block">{{ $message }}</span> 
                    @enderror
                </div>
            </div>
        </div>

        <!-- BUTTONS -->
        <div class="flex gap-4 pt-6">

            <button type="submit"
                    class="px-8 py-3 rounded-xl font-semibold text-white
                           bg-gradient-to-r from-emerald-500 to-cyan-500
                           shadow-lg shadow-emerald-500/30
                           hover:scale-105 transition duration-300">
                💾 Simpan Data
            </button>

            <a href="{{ route('admin.dashboard') }}"
               class="px-8 py-3 rounded-xl font-semibold text-gray-300
                      border border-white/10 bg-white/5
                      hover:bg-white/10 transition">
                ← Kembali
            </a>

        </div>

    </form>
</div>

@endsection
