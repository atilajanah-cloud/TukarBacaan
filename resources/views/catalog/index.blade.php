<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">TukarBacaan</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Katalog buku</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                @auth
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                @endauth
                <a class="rounded-full border border-emerald-200/80 bg-gradient-to-r from-amber-100 to-emerald-100 px-4 py-2 text-emerald-950 dark:border-emerald-700/60 dark:from-emerald-900/70 dark:to-amber-900/40 dark:text-emerald-100" href="{{ route('books.index') }}">Katalog</a>
                @auth
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
                @else
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('login') }}">Login</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('register') }}">Register</a>
                @endauth
            </nav>
        </div>
    </x-slot>

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-8">
            <section class="rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-amber-100/90 via-amber-50/80 to-emerald-100/90 p-6 shadow-sm sm:p-8 dark:border-emerald-800/50 dark:from-emerald-950/80 dark:via-stone-900/90 dark:to-amber-950/50">
                <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Baca, berbagi, berputar</p>
                <h2 class="mt-2 max-w-2xl text-3xl font-semibold leading-tight text-stone-900 dark:text-stone-100">Temukan bacaan berikutnya di dekatmu.</h2>
                <p class="mt-3 max-w-2xl text-stone-700 dark:text-stone-300">Tukar, pinjam, atau donasikan buku. Atur titik temu COD yang nyaman untuk semua.</p>
            </section>

            @if (session('status'))
                <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">{{ session('status') }}</p>
            @endif

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="GET" action="{{ route('books.index') }}" class="grid grid-cols-1 gap-4 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm md:grid-cols-4 dark:border-emerald-900/50 dark:bg-stone-900/85">
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="search">Judul atau penulis</label>
                    <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="search" name="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari buku atau penulis">
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="exchange_type">Jenis sirkulasi</label>
                    <select class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" id="exchange_type" name="exchange_type">
                        <option value="">Semua jenis</option>
                        @foreach (['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'] as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['exchange_type'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="area">Area / lokasi COD</label>
                    <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="area" name="area" value="{{ $filters['area'] ?? '' }}" placeholder="Contoh: Bandung">
                </div>
                <div class="flex items-end gap-3">
                    <button class="rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">Cari buku</button>
                    <a class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.index') }}">Atur ulang</a>
                </div>
            </form>

            @php
                $exchangeLabels = ['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
                $exchangeStyles = [
                    'swap' => 'bg-violet-100 text-violet-900 dark:bg-violet-950/80 dark:text-violet-200',
                    'borrow' => 'bg-sky-100 text-sky-900 dark:bg-sky-950/80 dark:text-sky-200',
                    'donate' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200',
                ];
            @endphp

            @if ($books->isEmpty())
                <div class="rounded-2xl border border-emerald-200/70 bg-white/85 p-8 text-center backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                    <h2 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Belum ada buku yang cocok</h2>
                    <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">Coba ubah kata pencarian atau filter area dan jenis sirkulasi.</p>
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($books as $book)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-emerald-200/70 bg-white/85 shadow-sm backdrop-blur-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-emerald-900/50 dark:bg-stone-900/85">
                            @if ($book->cover_image)
                                <img class="h-64 w-full bg-stone-200 object-cover dark:bg-stone-800" src="{{ asset('storage/'.$book->cover_image) }}" alt="Sampul {{ $book->title }}">
                            @else
                                <div class="flex h-64 items-center justify-center bg-gradient-to-br from-amber-100 to-emerald-100 text-sm font-medium text-stone-600 dark:from-amber-950/70 dark:to-emerald-950/80 dark:text-stone-300">Sampul belum tersedia</div>
                            @endif

                            <div class="flex flex-1 flex-col gap-5 p-5">
                                <div class="space-y-3">
                                    <div class="flex flex-wrap gap-2">
                                        <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exchangeStyles[$book->exchange_type] }}">{{ $exchangeLabels[$book->exchange_type] }}</span>
                                        <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-950 dark:bg-amber-950/80 dark:text-amber-200">Kondisi: {{ $book->condition }}</span>
                                    </div>
                                    <div>
                                        <h2 class="text-xl font-semibold text-stone-900 dark:text-stone-100">{{ $book->title }}</h2>
                                        <p class="mt-1 text-sm text-stone-600 dark:text-stone-400">oleh {{ $book->author }}</p>
                                    </div>
                                    <div class="flex items-center justify-between gap-3 border-t border-emerald-100 pt-3 text-sm dark:border-stone-800">
                                        <div>
                                            <p class="font-medium text-stone-800 dark:text-stone-200">{{ $book->user->name }}</p>
                                            <p class="text-stone-600 dark:text-stone-400">{{ $book->user->points }} poin reputasi</p>
                                        </div>
                                        <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-900 dark:bg-stone-800 dark:text-stone-300">{{ $book->area }}</span>
                                    </div>
                                </div>

                                @auth
                                    @if (auth()->id() !== $book->user_id)
                                        <form method="POST" action="{{ route('books.requests.store', $book) }}" class="mt-auto space-y-3 border-t border-emerald-100 pt-4 dark:border-stone-800">
                                            @csrf
                                            <h3 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Ajukan transaksi</h3>
                                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">
                                                Lokasi meetup
                                                <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" name="meetup_location" maxlength="255" required>
                                            </label>
                                            @if ($book->exchange_type === 'borrow')
                                                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">
                                                    Tanggal kembali (opsional)
                                                    <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" type="date" name="return_date">
                                                </label>
                                            @endif
                                            @if ($book->exchange_type === 'swap' && $offeredBooks->isNotEmpty())
                                                <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">
                                                    Buku yang ditawarkan (opsional)
                                                    <select class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" name="offered_book_id">
                                                        <option value="">Tidak menawarkan buku</option>
                                                        @foreach ($offeredBooks as $offeredBook)
                                                            <option value="{{ $offeredBook->id }}">{{ $offeredBook->title }}</option>
                                                        @endforeach
                                                    </select>
                                                </label>
                                            @endif
                                            <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">
                                                Catatan (opsional)
                                                <textarea class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" name="notes" rows="2" maxlength="5000"></textarea>
                                            </label>
                                            <button class="w-full rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">Kirim pengajuan</button>
                                        </form>
                                    @else
                                        <p class="mt-auto rounded-xl bg-amber-50 px-4 py-3 text-sm text-stone-700 dark:bg-stone-800 dark:text-stone-300">Ini buku yang Anda daftarkan.</p>
                                    @endif
                                @else
                                    <a class="mt-auto rounded-xl bg-emerald-800 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" href="{{ route('register') }}">Daftar untuk mengajukan</a>
                                @endauth
                            </div>
                        </article>
                    @endforeach
                </div>

                <div>{{ $books->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
