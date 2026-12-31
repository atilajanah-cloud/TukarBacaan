<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Book;
use App\Models\BookTransaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookCatalogControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_filters_available_books_by_search_type_and_area(): void
    {
        $owner = User::factory()->create(['points' => 35]);
        $matchingBook = $this->createBook($owner, [
            'title' => 'Cahaya Pagi',
            'exchange_type' => 'swap',
            'area' => 'Bandung Utara',
        ]);
        $this->assertSame($owner->id, $matchingBook->user()->value('id'));
        $this->createBook($owner, [
            'title' => 'Novel Senja',
            'author' => 'Cahaya Pagi',
            'exchange_type' => 'borrow',
            'area' => 'Bandung Utara',
        ]);
        $this->createBook($owner, [
            'title' => 'Cahaya Malam',
            'exchange_type' => 'swap',
            'area' => 'Jakarta',
        ]);
        $this->createBook($owner, [
            'title' => 'Cahaya Lama',
            'exchange_type' => 'swap',
            'area' => 'Bandung Utara',
            'status' => 'requested',
        ]);

        $response = $this->get(route('books.index', [
            'search' => 'Cahaya',
            'exchange_type' => 'swap',
            'area' => 'Bandung',
        ]));

        $response->assertOk()
            ->assertSee('Cahaya Pagi')
            ->assertSee('35 poin reputasi')
            ->assertDontSee('Novel Senja')
            ->assertDontSee('Cahaya Malam')
            ->assertDontSee('Cahaya Lama')
            ->assertViewHas('books', fn ($books): bool => $books->count() === 1
                && $books->first()->is($matchingBook));
    }

    public function test_public_catalog_escapes_book_content(): void
    {
        $owner = User::factory()->create();
        $title = '<script>alert(1)</script>';
        $this->createBook($owner, ['title' => $title]);

        $response = $this->get(route('books.index'));

        $response->assertOk()
            ->assertSee($title)
            ->assertDontSee($title, false);
    }

    public function test_unauthenticated_users_cannot_access_private_book_routes(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $book = $this->createBook($owner);
        $transaction = $this->createTransaction($book, $requester, $owner);

        $this->get(route('books.my'))->assertRedirect(route('login'));
        $this->post(route('books.store'))->assertRedirect(route('login'));
        $this->post(route('books.requests.store', $book))->assertRedirect(route('login'));
        $this->patch(route('book-transactions.status.update', $transaction), [
            'status' => 'approved',
        ])->assertRedirect(route('login'));
    }

    public function test_authenticated_user_can_create_a_book_with_a_public_cover(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post(route('books.store'), [
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
            'condition' => 'Baik',
            'exchange_type' => 'donate',
            'area' => 'Bandung',
            'cover_image' => UploadedFile::fake()->image('cover.png'),
        ]);

        $response->assertRedirect(route('books.my'));
        $book = Book::query()->where('title', 'Laut Bercerita')->firstOrFail();
        $this->assertSame($user->id, $book->user_id);
        $this->assertSame('available', $book->status);
        $this->assertNotNull($book->cover_image);
        Storage::disk('public')->assertExists($book->cover_image);
    }

    public function test_user_can_request_a_swap_and_reserve_both_books(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $book = $this->createBook($owner, ['exchange_type' => 'swap']);
        $offeredBook = $this->createBook($requester, [
            'title' => 'Buku Tawaran',
            'exchange_type' => 'swap',
        ]);

        $response = $this->actingAs($requester)->post(route('books.requests.store', $book), [
            'meetup_location' => 'Perpustakaan Kota',
            'offered_book_id' => $offeredBook->id,
            'notes' => 'Sampul masih bagus.',
        ]);

        $response->assertRedirect(route('books.my'));
        $this->assertDatabaseHas('book_transactions', [
            'book_id' => $book->id,
            'requester_id' => $requester->id,
            'owner_id' => $owner->id,
            'offered_book_id' => $offeredBook->id,
            'meetup_location' => 'Perpustakaan Kota',
            'status' => 'pending',
        ]);
        $this->assertSame('requested', $book->refresh()->status);
        $this->assertSame('requested', $offeredBook->refresh()->status);
    }

    public function test_borrow_request_does_not_require_a_return_date(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $book = $this->createBook($owner, ['exchange_type' => 'borrow']);

        $response = $this->actingAs($requester)->post(route('books.requests.store', $book), [
            'meetup_location' => 'Perpustakaan Kota',
        ]);

        $response->assertRedirect(route('books.my'));
        $this->assertDatabaseHas('book_transactions', [
            'book_id' => $book->id,
            'requester_id' => $requester->id,
            'return_date' => null,
            'status' => 'pending',
        ]);
        $this->assertSame('requested', $book->refresh()->status);
    }

    public function test_user_cannot_offer_a_swap_book_owned_by_another_user(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $otherUser = User::factory()->create();
        $book = $this->createBook($owner, ['exchange_type' => 'swap']);
        $offeredBook = $this->createBook($otherUser, ['exchange_type' => 'swap']);

        $response = $this->actingAs($requester)
            ->from(route('books.index'))
            ->post(route('books.requests.store', $book), [
                'meetup_location' => 'Perpustakaan Kota',
                'offered_book_id' => $offeredBook->id,
            ]);

        $response->assertSessionHasErrors('offered_book_id');
        $this->assertDatabaseCount('book_transactions', 0);
        $this->assertSame('available', $book->refresh()->status);
    }

    public function test_owner_can_approve_and_complete_a_borrow_and_both_users_earn_points(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $book = $this->createBook($owner, [
            'exchange_type' => 'borrow',
            'status' => 'requested',
        ]);
        $transaction = $this->createTransaction($book, $requester, $owner);

        $this->actingAs($owner)
            ->patch(route('book-transactions.status.update', $transaction), ['status' => 'approved'])
            ->assertRedirect();

        $this->assertSame('approved', $transaction->refresh()->status);
        $this->assertSame('borrowed', $book->refresh()->status);

        $this->actingAs($requester)
            ->patch(route('book-transactions.status.update', $transaction), ['status' => 'returned'])
            ->assertRedirect();

        $this->assertSame('returned', $transaction->refresh()->status);
        $this->assertSame('available', $book->refresh()->status);
        $this->assertSame(10, $owner->refresh()->points);
        $this->assertSame(10, $requester->refresh()->points);
    }

    public function test_owner_rejection_releases_requested_swap_books_without_awarding_points(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $book = $this->createBook($owner, [
            'exchange_type' => 'swap',
            'status' => 'requested',
        ]);
        $offeredBook = $this->createBook($requester, [
            'title' => 'Buku Tawaran',
            'exchange_type' => 'swap',
            'status' => 'requested',
        ]);
        $transaction = $this->createTransaction($book, $requester, $owner, [
            'offered_book_id' => $offeredBook->id,
        ]);

        $this->actingAs($owner)
            ->patch(route('book-transactions.status.update', $transaction), ['status' => 'rejected'])
            ->assertRedirect();

        $this->assertSame('rejected', $transaction->refresh()->status);
        $this->assertSame('available', $book->refresh()->status);
        $this->assertSame('available', $offeredBook->refresh()->status);
        $this->assertSame(0, $owner->refresh()->points);
        $this->assertSame(0, $requester->refresh()->points);
    }

    public function test_only_the_book_owner_can_approve_a_transaction(): void
    {
        $owner = User::factory()->create();
        $requester = User::factory()->create();
        $otherUser = User::factory()->create();
        $book = $this->createBook($owner, [
            'status' => 'requested',
        ]);
        $transaction = $this->createTransaction($book, $requester, $owner);

        $this->actingAs($otherUser)
            ->patch(route('book-transactions.status.update', $transaction), ['status' => 'approved'])
            ->assertForbidden();

        $this->assertSame('pending', $transaction->refresh()->status);
        $this->assertSame('requested', $book->refresh()->status);
    }

    public function test_authenticated_user_sees_owned_books_and_incoming_and_outgoing_transactions(): void
    {
        $user = User::factory()->create(['points' => 83]);
        $otherUser = User::factory()->create();
        $ownedBook = $this->createBook($user, ['title' => 'Buku Saya']);
        $requestedBook = $this->createBook($otherUser, ['title' => 'Buku Saya Ajukan']);
        $this->createTransaction($ownedBook, $otherUser, $user);
        $this->createTransaction($requestedBook, $user, $otherUser);

        $response = $this->actingAs($user)->get(route('books.my'));

        $response->assertOk()
            ->assertSee('Buku Saya')
            ->assertSee('Buku Saya Ajukan')
            ->assertSee('Permintaan transaksi masuk')
            ->assertSee('Permintaan transaksi keluar')
            ->assertSee('83');
    }

    public function test_dashboard_displays_greeting_recommendations_and_book_form_with_navbar_order(): void
    {
        $user = User::factory()->create(['name' => 'Jannah']);
        $otherUser = User::factory()->create();
        $recommendedBook = $this->createBook($otherUser, ['title' => 'Rekomendasi Pagi']);
        $this->createBook($user, ['title' => 'Buku Milik Sendiri']);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertOk()
            ->assertSee('Halo, Jannah')
            ->assertSee('Pengaturan profil')
            ->assertSee('Rekomendasi buku untuk anda')
            ->assertSee('Lihat selengkapnya')
            ->assertSee('Rekomendasi Pagi')
            ->assertDontSee('Buku Milik Sendiri')
            ->assertSee('Daftarkan buku untuk dibagikan')
            ->assertSeeInOrder(['Dashboard', 'Katalog', 'Buku saya'])
            ->assertViewHas('recommendedBooks', fn ($books): bool => $books->count() === 1
                && $books->first()->is($recommendedBook));
    }

    private function createBook(User $owner, array $attributes = []): Book
    {
        return Book::query()->create(array_merge([
            'user_id' => $owner->id,
            'title' => 'Buku Contoh',
            'author' => 'Penulis Contoh',
            'condition' => 'Baik',
            'exchange_type' => 'swap',
            'status' => 'available',
            'area' => 'Bandung',
        ], $attributes));
    }

    private function createTransaction(Book $book, User $requester, User $owner, array $attributes = []): BookTransaction
    {
        return BookTransaction::query()->create(array_merge([
            'book_id' => $book->id,
            'requester_id' => $requester->id,
            'owner_id' => $owner->id,
            'meetup_location' => 'Perpustakaan Kota',
            'status' => 'pending',
        ], $attributes));
    }
}
