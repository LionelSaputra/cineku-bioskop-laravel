<?php

namespace Database\Seeders;

use App\Models\Movie;
use Illuminate\Database\Seeder;

class MovieSeeder extends Seeder
{
    public function run(): void
    {
        $movies = [
            [
                'title' => 'Horizon Beyond',
                'genre' => 'Sci-Fi',
                'duration' => 136,
                'age_rating' => '13+',
                'director' => 'Christopher Nata',
                'cast' => 'Reza Pratama, Nadia Putri, Kevin Wijaya',
                'studio' => 'Studio 1 - IMAX',
                'release_year' => 2026,
                'price' => 55000,
                'synopsis' => 'Sebuah tim astronot menempuh perjalanan melintasi gerbang orbit tak dikenal untuk menemukan planet layak huni baru sebelum badai surya menghantam bumi.',
                'poster' => 'images/posters/movie-1.svg',
                'is_now_playing' => true,
            ],
            [
                'title' => 'Midnight Protocol',
                'genre' => 'Action',
                'duration' => 118,
                'age_rating' => '17+',
                'director' => 'Rama Prakoso',
                'cast' => 'Dimas Aditya, Clara Tan, Hendra Gunawan',
                'studio' => 'Studio 2 - Dolby Atmos',
                'release_year' => 2026,
                'price' => 50000,
                'synopsis' => 'Seorang mantan analis keamanan siber hanya punya waktu 12 jam untuk membongkar konspirasi pemadaman kota sambil melarikan diri dari kejaran sindikat.',
                'poster' => 'images/posters/movie-2.svg',
                'is_now_playing' => true,
            ],
            [
                'title' => 'Kopi & Awan',
                'genre' => 'Drama',
                'duration' => 108,
                'age_rating' => 'SU',
                'director' => 'Sinta Maharani',
                'cast' => 'Alya Kusuma, Bima Santoso, Larasati Dewi',
                'studio' => 'Studio 3 - Regular',
                'release_year' => 2025,
                'price' => 45000,
                'synopsis' => 'Di sebuah kedai kopi kecil di dataran tinggi Dieng, dua sahabat lama bertemu kembali dan belajar merelakan masa lalu demi mimpi baru.',
                'poster' => 'images/posters/movie-3.svg',
                'is_now_playing' => true,
            ],
            [
                'title' => 'Lentera Langit',
                'genre' => 'Animation',
                'duration' => 98,
                'age_rating' => 'SU',
                'director' => 'Fajar Nugroho',
                'cast' => 'Tania Wulandari, Rafi Mahendra, Gilang Saputra',
                'studio' => 'Studio 4 - Family',
                'release_year' => 2026,
                'price' => 45000,
                'synopsis' => 'Petualangan bocah penemu dan burung mekaniknya mencari lentera bintang yang hilang agar festival musim gugur di desa mereka dapat kembali bersinar.',
                'poster' => 'images/posters/movie-4.svg',
                'is_now_playing' => true,
            ],
            [
                'title' => 'Ruang Studio 4',
                'genre' => 'Horror',
                'duration' => 104,
                'age_rating' => '17+',
                'director' => 'Bagas Wirawan',
                'cast' => 'Vina Oktaviani, Arya Seno, Citra Lestari',
                'studio' => 'Studio 5 - Regular',
                'release_year' => 2026,
                'price' => 50000,
                'synopsis' => 'Kru film mahasiswa yang menyewa gedung bioskop tua untuk syuting tugas akhir menemukan gulungan film misterius yang memutar kejadian mengerikan di masa lalu.',
                'poster' => 'images/posters/movie-5.svg',
                'is_now_playing' => true,
            ],
            [
                'title' => 'Dosen Killer Liburan',
                'genre' => 'Comedy',
                'duration' => 102,
                'age_rating' => '13+',
                'director' => 'Eko Prasetyo',
                'cast' => 'Bayu Skak, Michelle Tan, Raka Pradana',
                'studio' => 'Studio 6 - Premiere',
                'release_year' => 2025,
                'price' => 45000,
                'synopsis' => 'Sekelompok mahasiswa yang kabur berlibur ke Bali justru tidak sengaja menginap di vila yang sama dengan dosen pembimbing skripsi mereka yang paling ditakuti.',
                'poster' => 'images/posters/movie-6.svg',
                'is_now_playing' => true,
            ],
        ];

        foreach ($movies as $movie) {
            Movie::updateOrCreate(['title' => $movie['title']], $movie);
        }
    }
}
