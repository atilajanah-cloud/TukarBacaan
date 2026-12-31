<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_creates_demo_accounts_and_catalog_without_duplicates(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertDatabaseCount('users', 2);
        $this->assertDatabaseCount('books', 6);

        $budi = User::query()->where('email', 'budi@example.com')->firstOrFail();
        $sari = User::query()->where('email', 'sari@example.com')->firstOrFail();

        $this->assertSame(80, $budi->points);
        $this->assertSame(125, $sari->points);
        $this->assertTrue(Hash::check('password123', $budi->password));
        $this->assertTrue(Hash::check('password123', $sari->password));

        $this->assertSame(
            ['borrow', 'donate', 'swap'],
            Book::query()->distinct()->orderBy('exchange_type')->pluck('exchange_type')->all(),
        );
        $this->assertSame(
            ['Bandung', 'Jakarta Selatan', 'Surabaya', 'Yogyakarta'],
            Book::query()->distinct()->orderBy('area')->pluck('area')->all(),
        );
    }
}
