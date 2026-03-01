@extends('layouts.admin')
@section('title', 'Edit Jabatan')

@section('content')

<div class="max-w-4xl mx-auto space-y-8">

    <!-- HEADER -->
    <div>
        <h1 class="text-4xl font-serif font-bold text-white tracking-wide">
            ✏️ Edit Jabatan
        </h1>
        <p class="text-gray-400 mt-2">
            Perbarui informasi struktur pemerintahan desa dengan tampilan yang elegan dan profesional.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-500/10 backdrop-blur-xl border border-red-500/30 
                    text-red-300 p-5 rounded-2xl shadow-lg">
            <ul class="list-disc list-inside space-y-1 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- FORM CARD -->
    <form action="{{ route('admin.government.update', $gov) }}" 
          method="POST"
          class="relative bg-white/5 backdrop-blur-xl border border-white/10 
                 rounded-3xl p-10 space-y-8 shadow-2xl">

        @csrf
        @method('PUT')

        <!-- Glow Effect -->
        <div class="absolute inset-0 rounded-3xl bg-gradient-to-r 
                    from-emerald-500/10 via-cyan-500/10 to-blue-500/10 
                    blur-2xl opacity-40 pointer-events-none"></div>

        <div class="relative space-y-8">

            <!-- URUTAN -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Urutan Tampil *
                </label>
                <input type="number" name="order"
                       value="{{ old('order', $gov->order) }}"
                       required
                       placeholder="1"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400
                              transition-all duration-300
                              @error('order') border-red-400 @enderror">
                @error('order') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- JABATAN -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Jabatan *
                </label>
                <input type="text" name="position"
                       value="{{ old('position', $gov->position) }}"
                       required
                       placeholder="Contoh: Kepala Desa"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-cyan-400
                              focus:border-cyan-400
                              transition-all duration-300
                              @error('position') border-red-400 @enderror">
                @error('position') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- NAMA -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Nama *
                </label>
                <input type="text" name="name"
                       value="{{ old('name', $gov->name) }}"
                       required
                       placeholder="Masukkan nama pejabat"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400
                              transition-all duration-300
                              @error('name') border-red-400 @enderror">
                @error('name') 
                    <span class="text-red-400 text-sm">{{ $message }}</span> 
                @enderror
            </div>

            <!-- TELEPON -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Nomor Telepon
                </label>
                <input type="tel" name="phone"
                       value="{{ old('phone', $gov->phone) }}"
                       placeholder="08xxxxxxxxxx"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-cyan-400
                              focus:border-cyan-400
                              transition-all duration-300">
            </div>

            <!-- EMAIL -->
            <div>
                <label class="block text-sm font-semibold text-gray-300 mb-2">
                    Email
                </label>
                <input type="email" name="email"
                       value="{{ old('email', $gov->email) }}"
                       placeholder="email@desa.id"
                       class="w-full px-5 py-3 rounded-xl bg-white/5 
                              border border-white/10 text-white
                              focus:ring-2 focus:ring-emerald-400
                              focus:border-emerald-400
                              transition-all duration-300">
            </div>

            <!-- BUTTON -->
            <div class="flex gap-4 pt-6">
                <button type="submit"
                        class="px-8 py-3 rounded-2xl font-semibold text-white
                               bg-gradient-to-r from-emerald-500 to-cyan-500
                               hover:scale-105 hover:shadow-[0_0_25px_rgba(16,185,129,0.5)]
                               transition-all duration-300">
                    💾 Update
                </button>

                <a href="{{ route('admin.government.index') }}"
                   class="px-8 py-3 rounded-2xl font-semibold
                          border border-white/20 text-gray-300
                          hover:bg-white/10 hover:text-white
                          transition-all duration-300">
                    ← Kembali
                </a>
            </div>

        </div>
    </form>
</div>

@endsection