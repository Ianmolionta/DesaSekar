<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SocialLink;

class SocialLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $socialLinks = [
            [
                'platform' => 'instagram',
                'url' => 'https://instagram.com',
                'is_active' => true,
            ],
            [
                'platform' => 'whatsapp',
                'url' => 'https://wa.me/62',
                'is_active' => true,
            ],
            [
                'platform' => 'facebook',
                'url' => 'https://facebook.com',
                'is_active' => true,
            ],
        ];

        foreach ($socialLinks as $link) {
            SocialLink::firstOrCreate(
                ['platform' => $link['platform']],
                $link
            );
        }
    }
}
