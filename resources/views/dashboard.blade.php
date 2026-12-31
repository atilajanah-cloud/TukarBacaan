<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">TukarBacaan</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Dashboard &amp; Katalog</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                <a class="rounded-full border border-emerald-200/80 bg-gradient-to-r from-amber-100 to-emerald-100 px-4 py-2 text-emerald-950 dark:border-emerald-700/60 dark:from-emerald-900/70 dark:to-amber-900/40 dark:text-emerald-100" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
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

            @if ($errors->any())
                <div role="alert" class="rounded-xl border border-rose-200 bg-rose-50 p-4 text-sm text-rose-900 dark:border-rose-800 dark:bg-rose-950/60 dark:text-rose-200">
                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <section class="flex flex-wrap items-center justify-between gap-5 rounded-2xl border border-emerald-200/70 bg-gradient-to-br from-amber-100/90 via-amber-50/80 to-emerald-100/90 p-6 shadow-sm sm:p-8 dark:border-emerald-800/50 dark:from-emerald-950/80 dark:via-stone-900/90 dark:to-amber-950/50">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Selamat datang</p>
                    <h2 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Halo, {{ $user->name }}</h2>
                    <p class="mt-1 text-sm text-stone-600 dark:text-stone-300">Jelajahi buku tersedia, lihat detail untuk mengajukan transaksi, atau bagikan buku Anda.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('books.create') }}" class="inline-flex items-center gap-2 rounded-xl bg-emerald-800 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600">
                        <span>+ Bagikan Buku</span>
                    </a>
                    <a href="{{ route('profile.edit') }}" class="inline-flex items-center gap-2 rounded-xl border border-emerald-200/80 bg-white/90 px-4 py-2.5 text-sm font-semibold text-stone-800 shadow-sm transition hover:bg-emerald-50 dark:border-emerald-800/60 dark:bg-stone-900/90 dark:text-stone-100 dark:hover:bg-stone-800">
                        <span>Pengaturan profil</span>
                        <svg class="h-5 w-5 text-stone-600 dark:text-stone-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z" />
                            <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                    </a>
                </div>
            </section>

            @php
                $exchangeLabels = ['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
                $exchangeStyles = [
                    'swap' => 'bg-violet-100 text-violet-900 dark:bg-violet-950/80 dark:text-violet-200',
                    'borrow' => 'bg-sky-100 text-sky-900 dark:bg-sky-950/80 dark:text-sky-200',
                    'donate' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200',
                ];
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

            <section id="katalog" class="space-y-5">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Katalog lengkap</p>
                    <h2 class="mt-1 text-xl font-semibold text-stone-900 dark:text-stone-100">Cari &amp; ajukan buku</h2>
                </div>

                <form method="GET" action="{{ route('dashboard') }}" class="grid grid-cols-1 gap-4 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm md:grid-cols-4 dark:border-emerald-900/50 dark:bg-stone-900/85">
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
                        <a class="rounded-xl px-4 py-2.5 text-sm font-medium text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Atur ulang</a>
                    </div>
                </form>

                @if ($books->isEmpty())
                    <div class="rounded-2xl border border-emerald-200/70 bg-white/85 p-8 text-center backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                        <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">Belum ada buku yang cocok</h3>
                        <p class="mt-2 text-sm text-stone-600 dark:text-stone-400">Coba ubah kata pencarian atau filter area dan jenis sirkulasi.</p>
                    </div>
                @else
                    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($books as $book)
                            <article class="flex flex-col overflow-hidden rounded-2xl border border-emerald-200/70 bg-white/85 shadow-sm backdrop-blur-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-emerald-900/50 dark:bg-stone-900/85">
                                <a href="{{ route('books.show', $book) }}">
                                    @if ($book->cover_image)
                                        <img class="h-56 w-full bg-stone-200 object-cover dark:bg-stone-800" src="{{ asset('storage/'.$book->cover_image) }}" alt="Sampul {{ $book->title }}">
                                    @else
                                        <div class="flex h-56 items-center justify-center bg-gradient-to-br from-amber-100 to-emerald-100 text-sm font-medium text-stone-600 dark:from-amber-950/70 dark:to-emerald-950/80 dark:text-stone-300">Sampul belum tersedia</div>
                                    @endif
                                </a>

                                <div class="flex flex-1 flex-col gap-4 p-5">
                                    <div class="space-y-2.5">
                                        <div class="flex flex-wrap gap-2">
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $exchangeStyles[$book->exchange_type] }}">{{ $exchangeLabels[$book->exchange_type] }}</span>
                                            <span class="rounded-full bg-amber-100 px-3 py-1 text-xs font-semibold text-amber-950 dark:bg-amber-950/80 dark:text-amber-200">Kondisi: {{ $book->condition }}</span>
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$book->status] ?? 'bg-stone-200 text-stone-800' }}">{{ $statusLabels[$book->status] ?? $book->status }}</span>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">{{ $book->title }}</h3>
                                            <p class="mt-0.5 text-sm text-stone-600 dark:text-stone-400">oleh {{ $book->author }}</p>
                                        </div>
                                        <div class="flex items-center justify-between gap-3 border-t border-emerald-100 pt-3 text-sm dark:border-stone-800">
                                            <div>
                                                <p class="font-medium text-stone-800 dark:text-stone-200">{{ $book->user->name }}</p>
                                                <p class="text-xs text-stone-600 dark:text-stone-400">{{ $book->user->points }} poin reputasi</p>
                                            </div>
                                            <span class="rounded-full bg-emerald-50 px-3 py-1 text-xs font-medium text-emerald-900 dark:bg-stone-800 dark:text-stone-300">{{ $book->area }}</span>
                                        </div>
                                    </div>

                                    <a href="{{ route('books.show', $book) }}" class="mt-auto rounded-xl bg-emerald-800 px-4 py-2.5 text-center text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600">
                                        {{ $book->user_id === $user->id ? 'Lihat detail buku Anda' : 'Lihat detail & ajukan' }}
                                    </a>
                                </div>
                            </article>
                        @endforeach
                    </div>

                    <div>{{ $books->links() }}</div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
