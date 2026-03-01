@extends('layouts.app')
@section('title', 'Terms of Service - Desa Sekar')

@section('content')

<div class="max-w-4xl mx-auto px-6 py-20 text-white">
    
    <!-- HEADER -->
    <section class="mb-16">
        <h1 class="text-5xl font-serif font-bold mb-4 text-cyan-400">
            Syarat dan Ketentuan Penggunaan
        </h1>
        <p class="text-gray-400 text-lg">
            Terakhir diperbarui: {{ date('d M Y') }}
        </p>
    </section>

    <!-- CONTENT -->
    <div class="space-y-12 text-gray-300">
        
        <!-- Section 1 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                1. Penerimaan Syarat dan Ketentuan
            </h2>
            <p class="leading-relaxed">
                Dengan mengakses dan menggunakan website serta layanan digital Desa Sekar, Anda setuju untuk mematuhi dan terikat oleh syarat dan ketentuan penggunaan ini. Jika Anda tidak setuju dengan syarat-syarat ini, silakan tidak menggunakan layanan kami.
            </p>
        </div>

        <!-- Section 2 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                2. Lisensi Penggunaan
            </h2>
            <p class="leading-relaxed">
                Kami memberikan lisensi terbatas, non-eksklusif, dan tidak dapat ditransfer untuk mengakses dan menggunakan layanan kami untuk keperluan pribadi. Anda setuju tidak akan menggunakan konten atau layanan untuk tujuan komersial tanpa persetujuan tertulis dari Desa Sekar.
            </p>
        </div>

        <!-- Section 3 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                3. Akun Pengguna dan Keamanan
            </h2>
            <p class="leading-relaxed mb-4">
                Jika Anda membuat akun pengguna, Anda bertanggung jawab untuk:
            </p>
            <ul class="list-disc list-inside space-y-2 ml-2">
                <li>Memberikan informasi yang akurat, lengkap, dan terbaru</li>
                <li>Menjaga kerahasiaan password dan username Anda</li>
                <li>Melaporkan akses tidak sah ke akun Anda segera</li>
                <li>Tidak menggunakan akun orang lain tanpa izin</li>
            </ul>
        </div>

        <!-- Section 4 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                4. Perilaku Pengguna yang Dilarang
            </h2>
            <p class="leading-relaxed mb-4">
                Anda setuju tidak akan:
            </p>
            <ul class="list-disc list-inside space-y-2 ml-2">
                <li>Mengirimkan konten yang mendiskriminasi, melecehkan, atau mengancam</li>
                <li>Mencoba mengakses sistem atau data tanpa otorisasi</li>
                <li>Mengunggah virus, malware, atau software berbahaya</li>
                <li>Mengganggu operasi normal layanan atau server kami</li>
                <li>Menggunakan automated tools untuk scraping atau data mining</li>
                <li>Menyebarkan informasi palsu atau konten yang menyesatkan</li>
            </ul>
        </div>

        <!-- Section 5 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                5. Hak Kekayaan Intelektual
            </h2>
            <p class="leading-relaxed">
                Semua konten yang terdapat di website kami, termasuk teks, gambar, logo, dan program, merupakan hak milik Desa Sekar atau pihak ketiga yang bersangkutan. Anda tidak dapat mengreproduksi, mendistribusikan, atau memodifikasi konten tanpa izin tertulis.
            </p>
        </div>

        <!-- Section 6 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                6. Pembatasan Tanggung Jawab
            </h2>
            <p class="leading-relaxed">
                Layanan kami disediakan "sebagaimana adanya" tanpa jaminan apapun. Desa Sekar tidak bertanggung jawab atas kerugian langsung atau tidak langsung yang timbul dari penggunaan atau ketidakmampuan menggunakan layanan kami, termasuk kehilangan data atau keuntungan bisnis.
            </p>
        </div>

        <!-- Section 7 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                7. Modifikasi Layanan
            </h2>
            <p class="leading-relaxed">
                Kami berhak untuk memodifikasi, menambah, atau mengurangi fitur layanan kami kapan saja. Perubahan signifikan akan diumumkan melalui website atau email kepada pengguna terdaftar.
            </p>
        </div>

        <!-- Section 8 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                8. Pemutusan Akun
            </h2>
            <p class="leading-relaxed">
                Kami berhak untuk menangguhkan atau menghentikan akun Anda jika Anda melanggar syarat dan ketentuan ini atau melakukan aktivitas yang merugikan atau mencurigakan. Anda dapat menghapus akun Anda kapan saja.
            </p>
        </div>

        <!-- Section 9 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                9. Konten Pihak Ketiga
            </h2>
            <p class="leading-relaxed">
                Website kami dapat berisi tautan ke website pihak ketiga. Kami tidak bertanggung jawab atas konten atau kebijakan privasi website tersebut. Penggunaan website pihak ketiga tunduk pada syarat dan ketentuan mereka sendiri.
            </p>
        </div>

        <!-- Section 10 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                10. Hukum yang Berlaku
            </h2>
            <p class="leading-relaxed">
                Syarat dan ketentuan ini tunduk pada peraturan perundang-undangan yang berlaku di Indonesia. Setiap perselisihan akan diselesaikan sesuai dengan hukum yang berlaku.
            </p>
        </div>

        <!-- Section 11 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                11. Kontak untuk Pertanyaan
            </h2>
            <p class="leading-relaxed">
                Jika Anda memiliki pertanyaan tentang syarat dan ketentuan ini, silakan hubungi kami melalui email resmi atau kunjungi kantor desa kami.
            </p>
        </div>

        <!-- Section 12 -->
        <div>
            <h2 class="text-2xl font-serif font-bold text-cyan-300 mb-4">
                12. Perubahan Syarat dan Ketentuan
            </h2>
            <p class="leading-relaxed">
                Kami dapat memperbarui syarat dan ketentuan ini tanpa pemberitahuan terlebih dahulu. Versi terbaru akan selalu tersedia di halaman ini. Penggunaan berkelanjutan atas layanan kami setelah perubahan berarti Anda menerima syarat yang diperbarui.
            </p>
        </div>

    </div>

    <!-- BACK BUTTON -->
    <div class="mt-16 pt-8 border-t border-white/10">
        <a href="{{ route('home') }}"
           class="inline-flex items-center gap-2 px-6 py-3 rounded-lg
           bg-cyan-500/20 hover:bg-cyan-500/30
           text-cyan-300 hover:text-cyan-200
           border border-cyan-400/30
           transition duration-300">
            ← Kembali ke Beranda
        </a>
    </div>

</div>

@endsection
