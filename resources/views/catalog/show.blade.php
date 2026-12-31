<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Detail buku</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">{{ $book->title }}</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                @auth
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('transactions.index') }}">Transaksi</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('chat.index') }}">Chat</a>
                @else
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.index') }}">Katalog</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('login') }}">Login</a>
                    <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('register') }}">Register</a>
                @endauth
            </nav>
        </div>
    </x-slot>

    @php
        $exchangeLabels = ['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
        $exchangeStyles = [
            'swap' => 'bg-violet-100 text-violet-900 dark:bg-violet-950/80 dark:text-violet-200',
            'borrow' => 'bg-sky-100 text-sky-900 dark:bg-sky-950/80 dark:text-sky-200',
            'donate' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200',
        ];
    @endphp

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-5xl space-y-6">
            <div>
                <a href="{{ auth()->check() ? route('dashboard') : route('books.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-800 hover:underline dark:text-emerald-300">
                    &larr; Kembali ke katalog
                </a>
            </div>

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 gap-8 rounded-2xl border border-emerald-200/70 bg-white/85 p-6 shadow-sm backdrop-blur-sm md:grid-cols-5 sm:p-8 dark:border-emerald-900/50 dark:bg-stone-900/85">
                <div class="md:col-span-2">
                    @if ($book->cover_image)
                        <img class="h-80 w-full rounded-2xl bg-stone-200 object-cover shadow-sm dark:bg-stone-800" src="{{ asset('storage/'.$book->cover_image) }}" alt="Sampul {{ $book->title }}">
                    @else
                        <div class="flex h-80 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 to-emerald-100 text-sm font-medium text-stone-600 dark:from-amber-950/70 dark:to-emerald-950/80 dark:text-stone-300">Sampul belum tersedia</div>
                    @endif
                </div>

                <div class="flex flex-col gap-6 md:col-span-3">
                    <div class="space-y-3">
                        <div class="flex flex-wrap gap-2">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exchangeStyles[$book->exchange_type] }}">{{ $exchangeLabels[$book->exchange_type] }}</span>
                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-950 dark:bg-amber-950/80 dark:text-amber-200">Kondisi: {{ $book->condition }}</span>
                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-semibold text-emerald-900 dark:bg-stone-800 dark:text-stone-300">{{ $book->area }}</span>
                        </div>
                        <h2 class="text-2xl font-bold text-stone-900 dark:text-stone-100">{{ $book->title }}</h2>
                        <p class="text-base text-stone-600 dark:text-stone-400">oleh {{ $book->author }}</p>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-emerald-100 bg-amber-50/50 p-4 dark:border-stone-800 dark:bg-stone-800/50">
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-stone-500 dark:text-stone-400">Pemilik buku</p>
                            <p class="text-base font-semibold text-stone-900 dark:text-stone-100">{{ $book->user->name }}</p>
                            <p class="text-xs text-stone-600 dark:text-stone-400">{{ $book->user->points }} poin reputasi</p>
                        </div>
                        @auth
                            @if (auth()->id() !== $book->user_id)
                                <a href="{{ route('chat.show', ['user' => $book->user_id, 'book_id' => $book->id]) }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-white px-4 py-2 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50 dark:border-emerald-700 dark:bg-stone-900 dark:text-emerald-200 dark:hover:bg-stone-800">
                                    Chat pemilik buku
                                </a>
                            @endif
                        @endauth
                    </div>

                    @auth
                        @if (auth()->id() !== $book->user_id)
                            @if ($book->status === 'available')
                                <form method="POST" action="{{ route('books.requests.store', $book) }}" class="space-y-4 border-t border-emerald-100 pt-5 dark:border-stone-800">
                                    @csrf
                                    <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Ajukan transaksi</h3>
                                    <label class="block text-sm font-medium text-stone-700 dark:text-stone-300">
                                        Lokasi meetup COD
                                        <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" name="meetup_location" maxlength="255" placeholder="Contoh: Perpustakaan Kota / Kafe ..." required>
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
                                        <textarea class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" name="notes" rows="3" maxlength="5000" placeholder="Tulis waktu meetup atau pertanyaan tambahan..."></textarea>
                                    </label>
                                    <button class="w-full rounded-xl bg-emerald-800 px-5 py-3 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">Kirim pengajuan</button>
                                </form>
                            @else
                                <p class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-stone-700 dark:bg-stone-800 dark:text-stone-300">Buku ini sedang dalam proses transaksi ({{ $book->status }}).</p>
                            @endif
                        @else
                            <div class="rounded-xl bg-amber-50 px-4 py-3 text-sm text-stone-700 dark:bg-stone-800 dark:text-stone-300">
                                Ini adalah buku yang Anda daftarkan.
                                <a href="{{ route('books.my') }}" class="font-semibold text-emerald-800 hover:underline dark:text-emerald-300">Kelola di Buku saya</a>.
                            </div>
                        @endif
                    @else
                        <a class="rounded-xl bg-emerald-800 px-5 py-3 text-center text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" href="{{ route('register') }}">Register dulu untuk lanjut</a>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
