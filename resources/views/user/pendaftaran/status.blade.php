@extends('layouts.app')
@section('title','Status Pendaftaran')

@section('content')

<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow p-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">📋 Status Pendaftaran</h1>
        <p class="text-gray-600 mb-6">Pantau status pendaftaran Anda</p>

        @if (session('success'))
            <div class="mb-6 bg-green-100 text-green-700 p-4 rounded-lg border border-green-300">
                ✓ {{ session('success') }}
            </div>
        @endif

        <!-- Status Card -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 border-2 border-blue-300 rounded-lg p-6 mb-6">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-sm text-gray-600 mb-1">Status Pendaftaran:</p>
                    <p class="text-2xl font-bold text-blue-700">
                        ⏳ Dalam Proses Verifikasi
                    </p>
                    <p class="text-sm text-gray-600 mt-2">
                        Pendaftaran Anda sedang diverifikasi oleh admin. Kami akan memberitahu Anda melalui email saat ada update.
                    </p>
                </div>
                <div class="text-4xl">📝</div>
            </div>
        </div>

        <!-- Info Pendaftaran -->
        <div class="bg-white border rounded-lg p-6 mb-6 space-y-4">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Data Pendaftaran Anda</h2>

            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Nama Lengkap</p>
                    <p class="font-semibold text-gray-800">{{ auth()->user()->name }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Email</p>
                    <p class="font-semibold text-gray-800">{{ auth()->user()->email }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Tanggal Terdaftar</p>
                    <p class="font-semibold text-gray-800">{{ auth()->user()->created_at->format('d M Y H:i') }}</p>
                </div>

                <div>
                    <p class="text-sm text-gray-600">Role Akun</p>
                    <p class="font-semibold text-gray-800">
                        <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">
                            {{ ucfirst(auth()->user()->role) }}
                        </span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Info Penting -->
        <div class="bg-yellow-50 border border-yellow-300 rounded-lg p-4 mb-6">
            <p class="text-sm text-yellow-800">
                <strong>⚠️ Informasi Penting:</strong><br>
                Pastikan data Anda sudah lengkap dan sesuai dengan dokumen resmi. Data yang tidak lengkap atau tidak sesuai akan ditolak oleh admin. Anda dapat mengubah data pendaftaran melalui tombol "Edit Data" di bawah.
            </p>
        </div>

        <!-- Tombol Aksi -->
        <div class="flex gap-4">
            <a href="{{ route('pendaftaran.edit') }}" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 font-semibold text-center">
                ✏️ Edit Data
            </a>
            <a href="{{ route('dashboard') }}" class="flex-1 bg-gray-300 text-gray-700 px-4 py-2 rounded-lg hover:bg-gray-400 font-semibold text-center">
                ← Kembali ke Dashboard
            </a>
        </div>

        <!-- FAQ -->
        <div class="mt-8 pt-6 border-t">
            <h3 class="text-lg font-bold text-gray-800 mb-4">❓ Pertanyaan Umum</h3>

            <div class="space-y-3">
                <details class="border rounded-lg">
                    <summary class="font-semibold p-4 cursor-pointer hover:bg-gray-50">
                        Berapa lama proses verifikasi?
                    </summary>
                    <div class="p-4 border-t bg-gray-50 text-sm text-gray-700">
                        Proses verifikasi biasanya memakan waktu 1-3 hari kerja. Anda akan menerima email notifikasi saat status berubah.
                    </div>
                </details>

                <details class="border rounded-lg">
                    <summary class="font-semibold p-4 cursor-pointer hover:bg-gray-50">
                        Bagaimana jika pendaftaran ditolak?
                    </summary>
                    <div class="p-4 border-t bg-gray-50 text-sm text-gray-700">
                        Jika pendaftaran ditolak, Anda akan menerima email dengan alasan penolakan. Anda dapat mengubah data dan mendaftarkan ulang.
                    </div>
                </details>

                <details class="border rounded-lg">
                    <summary class="font-semibold p-4 cursor-pointer hover:bg-gray-50">
                        Bisakah saya mengubah data setelah didaftar?
                    </summary>
                    <div class="p-4 border-t bg-gray-50 text-sm text-gray-700">
                        Ya, Anda dapat mengubah data melalui tombol "Edit Data" selama status masih dalam proses. Setelah disetujui, hubungi admin untuk perubahan.
                    </div>
                </details>
            </div>
        </div>
    </div>
</div>

@endsection
