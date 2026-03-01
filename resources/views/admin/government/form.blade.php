@extends('layouts.admin')
@section('title', $gov ? 'Edit Jabatan' : 'Tambah Jabatan')

@section('content')

<div class="max-w-3xl">
    <!-- Header -->
    <h1 class="text-3xl font-bold text-gray-800 mb-6">
        {{ $gov ? '✏️ Edit Jabatan' : '👥 Tambah Jabatan Pemerintah' }}
    </h1>

    @if ($errors->any())
        <div class="mb-6 bg-red-100 text-red-700 p-4 rounded-lg border border-red-300">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form -->
    <form action="{{ $gov ? route('admin.government.update', $gov) : route('admin.government.store') }}" 
          method="POST" class="bg-white rounded-xl shadow p-8 space-y-6">
        @csrf
        @if($gov) @method('PUT') @endif

        <!-- Urutan -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Urutan Tampil *</label>
            <input type="number" name="order" value="{{ old('order', $gov->order ?? 0) }}" 
                   placeholder="1" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 @error('order') border-red-500 @enderror">
            @error('order') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Jabatan -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Jabatan *</label>
            <input type="text" name="position" value="{{ old('position', $gov->position ?? '') }}" 
                   placeholder="Contoh: Kepala Desa, Sekretaris Desa" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 @error('position') border-red-500 @enderror">
            @error('position') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Nama -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nama *</label>
            <input type="text" name="name" value="{{ old('name', $gov->name ?? '') }}" 
                   placeholder="Masukkan nama pejabat" required
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500 @error('name') border-red-500 @enderror">
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Telepon -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Nomor Telepon</label>
            <input type="tel" name="phone" value="{{ old('phone', $gov->phone ?? '') }}" 
                   placeholder="08xxxxxxxxxx"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-semibold text-gray-700 mb-2">Email</label>
            <input type="email" name="email" value="{{ old('email', $gov->email ?? '') }}" 
                   placeholder="email@desa.id"
                   class="w-full px-4 py-2 border rounded-lg focus:ring-2 focus:ring-orange-500">
        </div>

        <!-- Tombol -->
        <div class="flex gap-4 pt-4">
            <button type="submit" class="bg-orange-600 text-white px-6 py-2 rounded-lg hover:bg-orange-700 font-semibold">
                {{ $gov ? '💾 Update' : '✓ Simpan Jabatan' }}
            </button>
            <a href="{{ route('admin.government.index') }}" class="bg-gray-300 text-gray-700 px-6 py-2 rounded-lg hover:bg-gray-400 font-semibold">
                ← Kembali
            </a>
        </div>
    </form>
</div>

@endsection
