<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Rak pribadi</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Buku saya</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="rounded-full border border-emerald-200/80 bg-gradient-to-r from-amber-100 to-emerald-100 px-4 py-2 text-emerald-950 dark:border-emerald-700/60 dark:from-emerald-900/70 dark:to-amber-900/40 dark:text-emerald-100" href="{{ route('books.my') }}">Buku saya</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('transactions.index') }}">Transaksi</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('chat.index') }}">Chat</a>
            </nav>
        </div>
    </x-slot>

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-8">
            @if (session('status'))
                <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">{{ session('status') }}</p>
            @endif

            @if ($books->total() > 0)
                <section class="flex flex-wrap items-center justify-between gap-5 rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-amber-100/90 via-amber-50/80 to-emerald-100/90 p-6 shadow-sm sm:p-8 dark:border-emerald-800/50 dark:from-emerald-950/80 dark:via-stone-900/90 dark:to-amber-950/50">
                    <div>
                        <p class="text-sm font-medium text-stone-600 dark:text-stone-300">Halo, {{ $user->name }}</p>
                        <h2 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Terima kasih sudah berbagi bacaan.</h2>
                    </div>
                    <div class="min-w-40 rounded-2xl border border-amber-200 bg-amber-100/80 px-6 py-4 text-center dark:border-amber-800/60 dark:bg-amber-950/60">
                        <p class="text-sm font-medium text-amber-950 dark:text-amber-200">Poin reputasi</p>
                        <p class="mt-1 text-3xl font-bold text-amber-950 dark:text-amber-100">{{ $user->points }}</p>
                    </div>
                </section>
            @endif

            @php
                $exchangeLabels = ['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
                $statusLabels = [
                    'available' => 'Tersedia',
                    'requested' => 'Menunggu pengajuan',
                    'borrowed' => 'Sedang dipinjam',
                    'swapped' => 'Sudah ditukar',
                    'donated' => 'Sudah didonasikan',
                ];
                $statusStyles = [
                    'available' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200',
                    'requested' => 'bg-amber-100 text-amber-950 dark:bg-amber-950/80 dark:text-amber-200',
                    'borrowed' => 'bg-sky-100 text-sky-900 dark:bg-sky-950/80 dark:text-sky-200',
                    'swapped' => 'bg-violet-100 text-violet-900 dark:bg-violet-950/80 dark:text-violet-200',
                    'donated' => 'bg-rose-100 text-rose-900 dark:bg-rose-950/80 dark:text-rose-200',
                ];
            @endphp

            <section class="space-y-5">
                <div class="flex flex-wrap items-end justify-between gap-4">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Koleksi terpublikasi</p>
                        <h2 class="mt-1 text-xl font-semibold text-stone-900 dark:text-stone-100">Daftar buku milik saya ({{ $books->total() }})</h2>
                    </div>
                    <a href="{{ route('books.create') }}" class="rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600">
                        + Daftarkan buku baru
                    </a>
                </div>

                @forelse ($books as $book)
                    @php
                        $number = ($books->firstItem() ?? 1) + $loop->index;
                    @endphp
                    <article class="flex flex-col gap-4 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm sm:flex-row sm:items-center dark:border-emerald-900/50 dark:bg-stone-900/85">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-amber-100 to-emerald-100 text-sm font-bold text-emerald-950 dark:from-emerald-900 dark:to-amber-900/60 dark:text-emerald-100">
                            #{{ $number }}
                        </div>
                        @if ($book->cover_image)
                            <img class="h-28 w-20 shrink-0 rounded-xl bg-stone-200 object-cover dark:bg-stone-800" src="{{ asset('storage/'.$book->cover_image) }}" alt="Sampul {{ $book->title }}">
                        @else
                            <div class="flex h-28 w-20 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-amber-100 to-emerald-100 text-center text-xs text-stone-600 dark:from-amber-950/70 dark:to-emerald-950/80 dark:text-stone-300">Tanpa sampul</div>
                        @endif
                        <div class="min-w-0 flex-1 space-y-2">
                            <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">{{ $book->title }}</h3>
                            <p class="text-sm text-stone-600 dark:text-stone-400">{{ $book->author }} · {{ $book->area }}</p>
                            <div class="flex flex-wrap gap-2">
                                <span class="rounded-full bg-violet-100 px-3 py-1 text-xs font-semibold text-violet-900 dark:bg-violet-950/80 dark:text-violet-200">{{ $exchangeLabels[$book->exchange_type] }}</span>
                                <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-950 dark:bg-amber-950/80 dark:text-amber-200">Kondisi: {{ $book->condition }}</span>
                                <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$book->status] ?? 'bg-stone-200 text-stone-800' }}">{{ $statusLabels[$book->status] ?? $book->status }}</span>
                            </div>
                        </div>
                        <a href="{{ route('books.show', $book) }}" class="shrink-0 rounded-xl border border-emerald-200/80 bg-white px-4 py-2 text-sm font-semibold text-emerald-900 transition hover:bg-emerald-50 dark:border-emerald-800/60 dark:bg-stone-800 dark:text-emerald-200 dark:hover:bg-stone-700">
                            Lihat detail
                        </a>
                    </article>
                @empty
                    <div class="rounded-2xl border border-emerald-200/70 bg-white/85 p-8 text-center backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                        <p class="text-sm text-stone-600 dark:text-stone-400">Koleksi Anda masih kosong. Daftarkan buku pertama Anda untuk dibagikan.</p>
                        <a href="{{ route('books.create') }}" class="mt-4 inline-block rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600">+ Daftarkan buku</a>
                    </div>
                @endforelse
                {{ $books->links() }}
            </section>
        </div>
    </div>
</x-app-layout>
