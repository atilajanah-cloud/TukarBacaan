<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $budi = User::updateOrCreate(
            ['email' => 'budi@example.com'],
            [
                'name' => 'Budi Santoso',
                'password' => 'password123',
                'email_verified_at' => now(),
                'points' => 80,
            ],
        );

        $sari = User::updateOrCreate(
            ['email' => 'sari@example.com'],
            [
                'name' => 'Sari Wulandari',
                'password' => 'password123',
                'email_verified_at' => now(),
                'points' => 125,
            ],
        );

        $books = [
            [
                'owner' => $budi,
                'title' => 'Laut Bercerita',
                'author' => 'Leila S. Chudori',
                'condition' => 'Sangat baik',
                'exchange_type' => 'swap',
                'area' => 'Bandung',
                'cover_image' => 'covers/laut-bercerita.svg',
            ],
            [
                'owner' => $budi,
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'condition' => 'Baik',
                'exchange_type' => 'borrow',
                'area' => 'Jakarta Selatan',
                'cover_image' => 'covers/bumi-manusia.svg',
            ],
            [
                'owner' => $budi,
                'title' => 'Filosofi Teras',
                'author' => 'Henry Manampiring',
                'condition' => 'Layak baca',
                'exchange_type' => 'donate',
                'area' => 'Yogyakarta',
                'cover_image' => 'covers/filosofi-teras.svg',
            ],
            [
                'owner' => $sari,
                'title' => 'Pulang',
                'author' => 'Tere Liye',
                'condition' => 'Sangat baik',
                'exchange_type' => 'swap',
                'area' => 'Surabaya',
                'cover_image' => 'covers/pulang.svg',
            ],
            [
                'owner' => $sari,
                'title' => 'Atomic Habits',
                'author' => 'James Clear',
                'condition' => 'Baik',
                'exchange_type' => 'borrow',
                'area' => 'Bandung',
                'cover_image' => 'covers/atomic-habits.svg',
            ],
            [
                'owner' => $sari,
                'title' => 'Negeri 5 Menara',
                'author' => 'Ahmad Fuadi',
                'condition' => 'Layak baca',
                'exchange_type' => 'donate',
                'area' => 'Jakarta Selatan',
                'cover_image' => 'covers/negeri-5-menara.svg',
            ],
            [
                'owner' => $budi,
                'title' => 'Laskar Pelangi',
                'author' => 'Andrea Hirata',
                'condition' => 'Sangat baik',
                'exchange_type' => 'swap',
                'area' => 'Yogyakarta',
                'cover_image' => 'covers/laskar-pelangi.svg',
            ],
            [
                'owner' => $sari,
                'title' => 'Cantik Itu Luka',
                'author' => 'Eka Kurniawan',
                'condition' => 'Baik',
                'exchange_type' => 'borrow',
                'area' => 'Semarang',
                'cover_image' => 'covers/cantik-itu-luka.svg',
            ],
            [
                'owner' => $budi,
                'title' => 'Sapiens',
                'author' => 'Yuval Noah Harari',
                'condition' => 'Sangat baik',
                'exchange_type' => 'borrow',
                'area' => 'Jakarta Pusat',
                'cover_image' => 'covers/sapiens.svg',
            ],
            [
                'owner' => $sari,
                'title' => 'Perahu Kertas',
                'author' => 'Dee Lestari',
                'condition' => 'Baik',
                'exchange_type' => 'donate',
                'area' => 'Malang',
                'cover_image' => 'covers/perahu-kertas.svg',
            ],
        ];

        foreach ($books as $book) {
            Book::updateOrCreate(
                [
                    'user_id' => $book['owner']->id,
                    'title' => $book['title'],
                ],
                [
                    'author' => $book['author'],
                    'condition' => $book['condition'],
                    'exchange_type' => $book['exchange_type'],
                    'status' => 'available',
                    'area' => $book['area'],
                    'cover_image' => $book['cover_image'],
                ],
            );
        }
    }
}
