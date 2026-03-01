<?php

namespace App\Http\Controllers;

use App\Models\GovernmentStructure;
use App\Models\VillageData;
use App\Models\Potential;
use App\Models\Article;
use App\Models\Announcement;

class PublicController extends Controller
{
    /**
     * Tampilkan halaman beranda
     */
    public function home()
    {
        $aboutUs = [
            [
                'icon' => '🏘️',
                'title' => 'Komunitas Solid',
                'summary' => 'Gotong royong sebagai pondasi sosial masyarakat.',
                'detail' => 'Desa Sekar dibangun atas fondasi nilai-nilai kebersamaan yang kuat. Gotong royong bukan hanya tradisi, tetapi merupakan cara hidup yang membuat setiap warga merasa menjadi bagian penting dari komunitas. Dari kegiatan pembersihan jalan hingga acara desa, semua dilakukan dengan semangat bersama yang tinggi.'
            ],
            [
                'icon' => '💻',
                'title' => 'Layanan Digital',
                'summary' => 'Pelayanan modern yang cepat dan transparan.',
                'detail' => 'Kami berkomitmen menghadirkan layanan pemerintahan yang memanfaatkan teknologi digital. Portal informasi desa memudahkan warga mengakses informasi publik dan mengajukan pengaduan. Transparansi adalah kunci dalam setiap keputusan dan kebijakan desa.'
            ],
            [
                'icon' => '🌾',
                'title' => 'Potensi Desa',
                'summary' => 'Pertanian, UMKM, dan wisata desa unggulan.',
                'detail' => 'Desa Sekar memiliki potensi ekonomi yang besar melalui sektor pertanian organik, UMKM kerajinan lokal, dan pengembangan wisata desa. Program pemberdayaan masyarakat fokus pada peningkatan daya saing produk lokal di pasar regional dan nasional.'
            ]
        ];
        
        // Ambil data desa dan statistik
        $villageData = VillageData::first();
        $latestArticle = Article::where('is_published', true)->latest('created_at')->first();
        $latestAnnouncement = Announcement::where('is_active', true)->latest('published_at')->first();
        
        return view('home', compact('aboutUs', 'villageData', 'latestArticle', 'latestAnnouncement'));
    }

    /**
     * Tampilkan halaman profil desa
     */
    public function profil()
    {
        $government = GovernmentStructure::orderBy('order')->get();
        $village = VillageData::first();
        
        return view('profil', compact('government', 'village'));
    }

    /**
     * Tampilkan halaman potensi desa
     */
    public function potensi()
    {
        $potentials = Potential::where('is_active', true)->latest()->get();
        
        return view('potensi', compact('potentials'));
    }

    /**
     * Tampilkan halaman berita
     */
    public function berita()
    {
        $articles = Article::where('is_published', true)->latest('created_at')->get();
        $announcements = Announcement::where('is_active', true)->latest('published_at')->get();
        
        return view('berita', compact('articles', 'announcements'));
    }

    /**
     * Tampilkan halaman privacy policy
     */
    public function privacy()
    {
        return view('privacy');
    }

    /**
     * Tampilkan halaman terms of service
     */
    public function terms()
    {
        return view('terms');
    }
}

