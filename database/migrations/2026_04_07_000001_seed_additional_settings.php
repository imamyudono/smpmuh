<?php

use Illuminate\Database\Migrations\Migration;
use App\Models\Setting;

return new class extends Migration
{
    public function up(): void
    {
        $settings = [
            // Hero Section
            ['key' => 'hero_title', 'value' => 'Bangun Masa Depan', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_title_highlight', 'value' => 'Gemilang Bersama Kami.', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_subtitle', 'value' => 'Sekolah menengah pertama terdepan dengan kurikulum inovatif, fasilitas modern, dan lingkungan belajar yang mendukung potensi siswa secara holistik.', 'group' => 'hero', 'type' => 'textarea'],
            ['key' => 'hero_badge', 'value' => 'Pendaftaran PPDB Dibuka!', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_image', 'value' => null, 'group' => 'hero', 'type' => 'image'],
            ['key' => 'hero_cta_text', 'value' => 'Daftar Sekarang', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_cta_link', 'value' => '/ppdb', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_cta2_text', 'value' => 'Kenali Kami', 'group' => 'hero', 'type' => 'text'],
            ['key' => 'hero_cta2_link', 'value' => '/profil', 'group' => 'hero', 'type' => 'text'],

            // Branding / Logo
            ['key' => 'school_logo', 'value' => null, 'group' => 'identity', 'type' => 'image'],
            ['key' => 'school_favicon', 'value' => null, 'group' => 'identity', 'type' => 'image'],
            ['key' => 'school_slogan', 'value' => 'Unggul & Berprestasi', 'group' => 'identity', 'type' => 'text'],

            // Social Media
            ['key' => 'social_facebook', 'value' => '#', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_instagram', 'value' => '#', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_youtube', 'value' => '#', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_tiktok', 'value' => '#', 'group' => 'social', 'type' => 'text'],
            ['key' => 'social_twitter', 'value' => '#', 'group' => 'social', 'type' => 'text'],

            // CTA Section (bottom of home page)
            ['key' => 'cta_title', 'value' => 'Siap Menjadi Bagian dari Kami?', 'group' => 'cta', 'type' => 'text'],
            ['key' => 'cta_subtitle', 'value' => 'Pendaftaran Peserta Didik Baru (PPDB) Tahun Ajaran 2026/2027 telah dibuka. Segera daftarkan diri Anda dan raih prestasi gemilang bersama kami.', 'group' => 'cta', 'type' => 'textarea'],
            ['key' => 'cta_image', 'value' => null, 'group' => 'cta', 'type' => 'image'],

            // Sejarah (Profile page)
            ['key' => 'school_history', 'value' => 'SMP Negeri 1 didirikan pada tanggal 17 Agustus 1985 berdasarkan Surat Keputusan Menteri Pendidikan dan Kebudayaan Republik Indonesia. Pada awalnya, sekolah ini menempati bangunan sederhana dengan hanya 3 ruang belajar dan 1 ruang guru. Seiring dengan perkembangan waktu, sekolah terus mengalami transformasi dari segi fisik maupun sistem pembelajaran. Saat ini sekolah telah bermetamorfosis menjadi sekolah percontohan dengan fasilitas modern dan guru-guru profesional.', 'group' => 'identity', 'type' => 'textarea'],
            ['key' => 'principal_photo', 'value' => null, 'group' => 'identity', 'type' => 'image'],

            // Facility section titles (home page)
            ['key' => 'facility_section_title', 'value' => 'Lingkungan Belajar Terbaik.', 'group' => 'content', 'type' => 'text'],
            ['key' => 'facility_section_subtitle', 'value' => 'Kami menyediakan fasilitas lengkap untuk menunjang kegiatan akademik dan non-akademik siswa secara optimal.', 'group' => 'content', 'type' => 'textarea'],
            ['key' => 'news_section_title', 'value' => 'Tetap Terhubung dengan Kami.', 'group' => 'content', 'type' => 'text'],

            // Google Maps Embed
            ['key' => 'google_maps_embed', 'value' => '', 'group' => 'identity', 'type' => 'textarea'],
        ];

        foreach ($settings as $s) {
            Setting::firstOrCreate(['key' => $s['key']], $s);
        }
    }

    public function down(): void
    {
        $keys = [
            'hero_title', 'hero_title_highlight', 'hero_subtitle', 'hero_badge', 'hero_image',
            'hero_cta_text', 'hero_cta_link', 'hero_cta2_text', 'hero_cta2_link',
            'school_logo', 'school_favicon', 'school_slogan',
            'social_facebook', 'social_instagram', 'social_youtube', 'social_tiktok', 'social_twitter',
            'cta_title', 'cta_subtitle', 'cta_image',
            'school_history', 'principal_photo',
            'facility_section_title', 'facility_section_subtitle', 'news_section_title',
            'google_maps_embed',
        ];
        Setting::whereIn('key', $keys)->delete();
    }
};
