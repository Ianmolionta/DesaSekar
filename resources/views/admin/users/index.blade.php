@extends('layouts.admin')
@section('title', 'Kelola User')

@section('content')

<div class="space-y-8">

    <!-- HEADER -->
    <div class="flex items-center justify-between">
        <div>
            <h1 class="text-3xl font-serif font-bold text-white">
                👥 Kelola User
            </h1>
            <p class="text-gray-400 text-sm mt-2">
                Manajemen akun pengguna sistem desa
            </p>
        </div>
    </div>

    <!-- ALERT SUCCESS -->
    @if (session('success'))
        <div class="bg-emerald-500/10 border border-emerald-400/30 
                    text-emerald-300 p-4 rounded-xl backdrop-blur-md">
            ✓ {{ session('success') }}
        </div>
    @endif

    <!-- ALERT ERROR -->
    @if (session('error'))
        <div class="bg-red-500/10 border border-red-400/30 
                    text-red-300 p-4 rounded-xl backdrop-blur-md">
            ✗ {{ session('error') }}
        </div>
    @endif

    <!-- TABLE CARD -->
    <div class="bg-white/5 backdrop-blur-xl border border-white/10
                rounded-2xl shadow-2xl shadow-cyan-500/10 overflow-hidden">

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <!-- HEAD -->
                <thead class="bg-white/5 border-b border-white/10">
                    <tr class="text-gray-300 text-left">
                        <th class="px-6 py-4 font-semibold">ID</th>
                        <th class="px-6 py-4 font-semibold">Nama</th>
                        <th class="px-6 py-4 font-semibold">Email</th>
                        <th class="px-6 py-4 font-semibold">Role</th>
                        <th class="px-6 py-4 font-semibold">Terdaftar</th>
                        <th class="px-6 py-4 font-semibold">Aksi</th>
                    </tr>
                </thead>

                <!-- BODY -->
                <tbody class="divide-y divide-white/5">

                    @forelse ($users as $user)
                        <tr class="hover:bg-white/5 transition duration-200 text-gray-300">

                            <td class="px-6 py-4">{{ $user->id }}</td>
                            <td class="px-6 py-4 font-semibold text-white">
                                {{ $user->name }}
                            </td>
                            <td class="px-6 py-4 text-gray-400">
                                {{ $user->email }}
                            </td>

                            <!-- ROLE BADGE -->
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $user->role === 'admin'
                                        ? 'bg-emerald-500/20 text-emerald-300 border border-emerald-400/30'
                                        : 'bg-cyan-500/20 text-cyan-300 border border-cyan-400/30' }}">
                                    {{ ucfirst($user->role) }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-gray-400">
                                {{ $user->created_at->format('d M Y') }}
                            </td>

                            <!-- ACTION -->
                            <td class="px-6 py-4">
                                <div class="flex gap-3">

                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="px-4 py-2 rounded-lg text-xs font-semibold
                                              bg-cyan-500/20 text-cyan-300
                                              border border-cyan-400/30
                                              hover:bg-cyan-500/30 transition">
                                        ✏️ Edit
                                    </a>

                                    <form action="{{ route('admin.users.destroy', $user) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                        @csrf @method('DELETE')

                                        <button type="submit"
                                                class="px-4 py-2 rounded-lg text-xs font-semibold
                                                       bg-red-500/20 text-red-300
                                                       border border-red-400/30
                                                       hover:bg-red-500/30 transition">
                                            🗑️ Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6"
                                class="px-6 py-8 text-center text-gray-500">
                                Tidak ada user yang terdaftar
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- BACK BUTTON -->
    <div>
        <a href="{{ route('admin.dashboard') }}"
           class="inline-block px-6 py-3 rounded-xl font-semibold text-gray-300
                  bg-white/5 border border-white/10
                  hover:bg-white/10 transition">
            ← Kembali ke Dashboard
        </a>
    </div>

</div>

@endsection
