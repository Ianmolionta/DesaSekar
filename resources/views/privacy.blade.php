@extends('layouts.app')
@section('title', 'Privacy Policy - Desa Sekar')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-20 text-white">
    
    <!-- HEADER -->
    <section class="mb-16">
        <h1 class="text-5xl font-serif font-bold mb-4 text-emerald-400">
            Kebijakan Privasi
        </h1>
        <p class="text-gray-400 text-lg">
            Terakhir diperbarui: {{ date('d M Y') }}
        </p>
    </section>

    <!-- CONTENT -->
    <div class="space-y-12 text-gray-300">
        
        <!-- Section 1 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                1. Pendahuluan
            </h2>
            <p class="leading-relaxed">
                Kebijakan Privasi ini menjelaskan bagaimana Desa Sekar mengumpulkan, menggunakan, melindungi, dan memproses informasi pribadi Anda melalui website dan sistem layanan digital kami. Kami berkomitmen untuk menjaga kerahasiaan dan keamanan data Anda.
            </p>
        </div>

        <!-- Section 2 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                2. Informasi yang Kami Kumpulkan
            </h2>
            <ul class="list-disc list-inside space-y-2 ml-2">
                <li>Informasi pribadi: nama, alamat, nomor identitas, dan kontak Anda</li>
                <li>Informasi pendaftaran: email, password, dan data profil pengguna</li>
                <li>Informasi penggunaan: log akses, halaman yang dikunjungi, dan aktivitas interaksi</li>
                <li>Data teknis: alamat IP, jenis browser, dan perangkat yang digunakan</li>
            </ul>
        </div>

        <!-- Section 3 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                3. Penggunaan Informasi
            </h2>
            <p class="leading-relaxed mb-4">
                Informasi yang kami kumpulkan digunakan untuk:
            </p>
            <ul class="list-disc list-inside space-y-2 ml-2">
                <li>Memberikan dan meningkatkan layanan digital desa</li>
                <li>Memproses pendaftaran dan administrasi kependudukan</li>
                <li>Mengirimkan notifikasi dan informasi penting</li>
                <li>Menganalisis penggunaan sistem untuk keperluan pengembangan</li>
                <li>Memenuhi kewajiban hukum dan regulasi pemerintah</li>
            </ul>
        </div>

        <!-- Section 4 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                4. Keamanan Data
            </h2>
            <p class="leading-relaxed">
                Kami menerapkan standar keamanan teknologi informasi untuk melindungi data pribadi Anda dari akses tidak sah, perubahan, atau pengungkapan. Semua transmisi data dienkripsi dan disimpan di server yang aman. Namun, kami tidak dapat menjamin keamanan 100% di internet.
            </p>
        </div>

        <!-- Section 5 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                5. Hak Pengguna
            </h2>
            <p class="leading-relaxed mb-4">
                Anda memiliki hak untuk:
            </p>
            <ul class="list-disc list-inside space-y-2 ml-2">
                <li>Mengakses data pribadi Anda yang kami miliki</li>
                <li>Meminta koreksi atau pembaruan data yang tidak akurat</li>
                <li>Menghapus akun dan data pribadi Anda</li>
                <li>Menarik persetujuan pengolahan data kapan saja</li>
            </ul>
        </div>

        <!-- Section 6 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                6. Kontak Kami
            </h2>
            <p class="leading-relaxed">
                Jika Anda memiliki pertanyaan atau kekhawatiran tentang kebijakan privasi ini, silakan hubungi kami melalui email resmi Desa Sekar atau kunjungi kantor desa secara langsung.
            </p>
        </div>

        <!-- Section 7 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-emerald-300 mb-4">
                7. Perubahan Kebijakan
            </h2>
            <p class="leading-relaxed">
                Kami dapat memperbarui kebijakan privasi ini dari waktu ke waktu. Perubahan akan dipublikasikan di halaman ini dengan tanggal pembaruan terbaru. Penggunaan berkelanjutan atas layanan kami setelah perubahan berarti Anda menerima kebijakan yang diperbarui.
            </p>
        </div>

    </div>

    <!-- BACK BUTTON -->
    <div class="mt-16 pt-8 border-t border-white/10">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-lg
           bg-emerald-500/20 hover:bg-emerald-500/30
           text-emerald-300 hover:text-emerald-200
           border border-emerald-400/30
           transition duration-300">
            ← Kembali ke Beranda
        </a>
    </div>

</div>

@endsection
