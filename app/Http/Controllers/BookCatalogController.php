<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\BookTransaction;
use App\Models\User;
use Illuminate\Database\Query\Builder as QueryBuilder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class BookCatalogController extends Controller
{
    public function index(Request $request): View
    {
        [$books, $filters] = $this->filteredAvailableBooks($request);

        return view('catalog.index', [
            'books' => $books,
            'filters' => $filters,
            'offeredBooks' => $this->offeredSwapBooks($request->user()),
        ]);
    }

    public function dashboard(Request $request): View
    {
        $user = $request->user();
        [$books, $filters] = $this->filteredAvailableBooks($request);

        return view('dashboard', [
            'user' => $user,
            'books' => $books,
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, Book $book): View
    {
        $book->load('user');

        return view('catalog.show', [
            'book' => $book,
            'offeredBooks' => $this->offeredSwapBooks($request->user()),
        ]);
    }

    public function createBook(): View
    {
        return view('catalog.create');
    }

    public function myBooks(Request $request): View
    {
        $user = $request->user();

        return view('catalog.my-books', [
            'user' => $user,
            'books' => $user->books()->latest()->paginate(10, ['*'], 'booksPage'),
        ]);
    }

    public function transactions(Request $request): View
    {
        $user = $request->user();

        return view('catalog.transactions', [
            'user' => $user,
            'incomingTransactions' => $user->ownedBookTransactions()
                ->with(['book', 'requester', 'offeredBook'])
                ->latest()
                ->paginate(10, ['*'], 'incomingPage'),
            'outgoingTransactions' => $user->requestedBookTransactions()
                ->with(['book', 'owner', 'offeredBook'])
                ->latest()
                ->paginate(10, ['*'], 'outgoingPage'),
        ]);
    }

    /**
     * @return array{0: \Illuminate\Contracts\Pagination\LengthAwarePaginator, 1: array<string, mixed>}
     */
    private function filteredAvailableBooks(Request $request): array
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'exchange_type' => ['nullable', Rule::in(['swap', 'borrow', 'donate'])],
            'area' => ['nullable', 'string', 'max:255'],
        ]);

        $books = Book::query()
            ->with('user')
            ->when($filters['search'] ?? null, function ($query, string $search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhere('author', 'like', "%{$search}%");
                });
            })
            ->when($filters['exchange_type'] ?? null, fn ($query, string $exchangeType) => $query->where('exchange_type', $exchangeType))
            ->when($filters['area'] ?? null, fn ($query, string $area) => $query->where('area', 'like', "%{$area}%"))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return [$books, $filters];
    }

    private function offeredSwapBooks(?User $user)
    {
        return $user?->books()
            ->where('status', 'available')
            ->where('exchange_type', 'swap')
            ->orderBy('title')
            ->get() ?? collect();
    }

    public function storeBook(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'condition' => ['required', 'string', 'max:255'],
            'exchange_type' => ['required', Rule::in(['swap', 'borrow', 'donate'])],
            'area' => ['required', 'string', 'max:255'],
            'cover_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $coverImagePath = null;

        if ($request->hasFile('cover_image')) {
            $coverImagePath = $request->file('cover_image')->store('covers', 'public');

            if ($coverImagePath === false) {
                throw new RuntimeException('Sampul buku gagal disimpan.');
            }
        }

        $request->user()->books()->create([
            'title' => $validated['title'],
            'author' => $validated['author'],
            'condition' => $validated['condition'],
            'exchange_type' => $validated['exchange_type'],
            'area' => $validated['area'],
            'cover_image' => $coverImagePath,
            'status' => 'available',
        ]);

        return redirect()->route('books.my')->with('status', 'Buku berhasil ditambahkan.');
    }

    public function storeRequest(Request $request, Book $book): RedirectResponse
    {
        abort_if($book->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'meetup_location' => ['required', 'string', 'max:255'],
            'return_date' => [
                Rule::excludeIf($book->exchange_type !== 'borrow'),
                'nullable',
                'date',
            ],
            'offered_book_id' => [
                Rule::excludeIf($book->exchange_type !== 'swap'),
                'nullable',
                'integer',
                Rule::exists('books', 'id')->where(function (QueryBuilder $query) use ($request): void {
                    $query->where('user_id', $request->user()->id)
                        ->where('status', 'available')
                        ->where('exchange_type', 'swap');
                }),
            ],
            'notes' => ['nullable', 'string', 'max:5000'],
        ]);

        DB::transaction(function () use ($book, $request, $validated): void {
            $offeredBookId = $validated['offered_book_id'] ?? null;
            $bookIds = collect([$book->id, $offeredBookId])
                ->filter()
                ->unique()
                ->sort()
                ->values();
            $lockedBooks = Book::query()
                ->whereKey($bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $targetBook = $lockedBooks->get($book->id);

            abort_if($targetBook === null, 404);

            abort_unless($targetBook->status === 'available', 409);

            if ($offeredBookId !== null) {
                $offeredBook = $lockedBooks->get($offeredBookId);

                abort_unless(
                    $offeredBook !== null
                    && $offeredBook->user_id === $request->user()->id
                    && $offeredBook->status === 'available'
                    && $offeredBook->exchange_type === 'swap',
                    409,
                );

                $offeredBook->update(['status' => 'requested']);
            }

            BookTransaction::query()->create([
                'book_id' => $targetBook->id,
                'requester_id' => $request->user()->id,
                'owner_id' => $targetBook->user_id,
                'offered_book_id' => $offeredBookId,
                'meetup_location' => $validated['meetup_location'],
                'return_date' => $validated['return_date'] ?? null,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            $targetBook->update(['status' => 'requested']);
        });

        return redirect()->route('books.my')->with('status', 'Pengajuan transaksi berhasil dikirim.');
    }

    public function updateStatus(Request $request, BookTransaction $bookTransaction): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'completed', 'returned'])],
        ]);

        DB::transaction(function () use ($bookTransaction, $request, $validated): void {
            $transaction = BookTransaction::query()
                ->lockForUpdate()
                ->findOrFail($bookTransaction->id);
            $bookIds = [$transaction->book_id];

            if ($transaction->offered_book_id !== null) {
                $bookIds[] = $transaction->offered_book_id;
            }

            $lockedBooks = Book::query()
                ->whereKey($bookIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $book = $lockedBooks->get($transaction->book_id);

            abort_if($book === null, 404);

            $newStatus = $validated['status'];
            $user = $request->user();

            if (in_array($newStatus, ['approved', 'rejected'], true)) {
                abort_unless($user->id === $transaction->owner_id, 403);
                abort_unless($transaction->status === 'pending' && $book->status === 'requested', 409);

                if ($newStatus === 'approved') {
                    $book->status = match ($book->exchange_type) {
                        'borrow' => 'borrowed',
                        'swap' => 'swapped',
                        'donate' => 'donated',
                    };
                    $book->save();

                    if ($book->exchange_type === 'swap' && $transaction->offered_book_id !== null) {
                        $offeredBook = $lockedBooks->get($transaction->offered_book_id);

                        abort_unless(
                            $offeredBook !== null
                            && $offeredBook->user_id === $transaction->requester_id
                            && $offeredBook->status === 'requested',
                            409,
                        );

                        $offeredBook->update(['status' => 'swapped']);
                    }
                } else {
                    $book->update(['status' => 'available']);

                    if ($transaction->offered_book_id !== null) {
                        Book::query()
                            ->whereKey($transaction->offered_book_id)
                            ->where('status', 'requested')
                            ->update(['status' => 'available']);
                    }
                }
            } else {
                abort_unless(
                    $user->id === $transaction->requester_id
                    || $user->id === $transaction->owner_id,
                    403,
                );
                abort_unless($transaction->status === 'approved', 409);
                abort_unless($book->exchange_type === 'borrow' || $newStatus === 'completed', 422);

                if ($book->exchange_type === 'borrow') {
                    abort_unless($book->status === 'borrowed', 409);
                    $book->update(['status' => 'available']);
                }

                User::query()
                    ->whereKey([$transaction->requester_id, $transaction->owner_id])
                    ->increment('points', 10);
            }

            $transaction->update(['status' => $newStatus]);
        });

        return back()->with('status', 'Status transaksi berhasil diperbarui.');
    }
}
