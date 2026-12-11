<?php

namespace Database\Seeders;

use App\Models\Article;
use App\Models\CompanyProfile;
use App\Models\Gallery;
use Illuminate\Database\Seeder;

class CompanyContentSeeder extends Seeder
{
    public function run(): void
    {
        CompanyProfile::updateOrCreate(
            ['id' => 1],
            [
                'company_name' => 'PT Maja Agung Elektrindo',
                'brand_name' => 'BlackSpider',
                'about_short' => 'Kami adalah perusahaan yang bergerak di bidang penyediaan sound system dan speaker profesional dengan merk andalan BlackSpider. Kami melayani kebutuhan audio panggung, aula, tempat ibadah, karaoke, dan komponen audio berkualitas.',
                'about_detail' => 'PT Maja Agung Elektrindo adalah perusahaan yang bergerak di bidang perakitan dan distribusi peralatan audio serta sound system profesional di Indonesia. Produk speaker BlackSpider banyak digunakan untuk sound system lapangan, panggung pertunjukan, acara hajatan, ruang karaoke, aula sekolah, hingga sound sistem tempat ibadah karena kualitas suaranya yang kuat dan harganya yang ramah di kantong.',
                'vision' => 'Menjadi penyedia solusi speaker dan sound system terpercaya di Indonesia yang memberikan kualitas audio maksimal dengan harga yang terjangkau bagi seluruh masyarakat.',
                'mission' => "Menghadirkan produk speaker BlackSpider yang awet dan tahan lama.\nMenjaga kontrol kualitas (Quality Control) pada setiap produk audio.\nMemberikan pelayanan terbaik dan ketersediaan stok yang memadai.\nMenjalin kerjasama yang baik dengan mitra toko audio di berbagai daerah.",
                'address' => 'Jalan Industri Raya III Blok AD No.3, Bunder, Kec. Cikupa, Kabupaten Tangerang, Banten 15136',
                'phone' => '(031) 8989-1234 / (021) 5902220',
                'email' => 'info@majaagung.co.id',
                'operational_hours' => 'Senin - Jumat: 08.00 - 17.00 WIB',
                'logo' => 'images/products/box450.jpg',
            ]
        );

        Article::updateOrCreate(
            ['title' => 'Tips Memilih Subwoofer Aktif untuk Sound System Lapangan'],
            [
                'category' => 'Edukasi Audio',
                'author' => 'Tim Teknis BlackSpider',
                'content' => 'Memilih subwoofer aktif untuk kebutuhan panggung dan lapangan membutuhkan perhatian khusus pada daya RMS, ukuran driver (15 inch atau 18 inch), serta modul amplifier Class-D. Seri BlackSpider GT-15 Active Subwoofer hadir dengan daya 800 Watt Continuous dan DSP onboard untuk menghasilkan dentuman bass yang solid tanpa distorsi.',
                'image' => 'images/products/gt15.jpg',
                'published_at' => '2026-12-01',
            ]
        );

        Article::updateOrCreate(
            ['title' => 'Keunggulan Komponen Speaker Woofer BlackSpider Seri Pro'],
            [
                'category' => 'Berita Produk',
                'author' => 'Admin PT Maja Agung Elektrindo',
                'content' => 'Setiap komponen driver woofer BlackSpider ukuran 6.5 inch hingga 15 inch diproduksi menggunakan voice coil tahan panas dan magnet ferrite berdaya tinggi. Seluruh unit melewati tahap Quality Control ketat di pabrik Cikupa sebelum didistribusikan ke seluruh mitra toko audio di Indonesia.',
                'image' => 'images/products/speaker15in.jpg',
                'published_at' => '2026-12-05',
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Unit Produksi Box Speaker BS-450 Pro'],
            [
                'category' => 'Produk & Perakitan',
                'description' => 'Hasil perakitan box speaker pasif profesional dua arah dengan finishing polyurea tahan cuaca.',
                'image' => 'images/products/box450.jpg',
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Pengujian Audio Stage Monitor JBO-15'],
            [
                'category' => 'Quality Control',
                'description' => 'Proses uji respons frekuensi dan artikulasi vokal sebelum pengiriman ke distributor.',
                'image' => 'images/products/jbo15.jpg',
            ]
        );

        Gallery::updateOrCreate(
            ['title' => 'Paket Audio System KA-130 untuk Aula & Ibadah'],
            [
                'category' => 'Instalasi Audio',
                'description' => 'Set audio lengkap terintegrasi amplifier dan equalizer grafik 7-band.',
                'image' => 'images/products/ka130.jpg',
            ]
        );
    }
}