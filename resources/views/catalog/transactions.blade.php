<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Sirkulasi</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Transaksi saya</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
                <a class="rounded-full border border-emerald-200/80 bg-gradient-to-r from-amber-100 to-emerald-100 px-4 py-2 text-emerald-950 dark:border-emerald-700/60 dark:from-emerald-900/70 dark:to-amber-900/40 dark:text-emerald-100" href="{{ route('transactions.index') }}">Transaksi</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('chat.index') }}">Chat</a>
            </nav>
        </div>
    </x-slot>

    @php
        $exchangeLabels = ['swap' => 'Tukar / barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
        $statusLabels = [
            'pending' => 'Menunggu',
            'approved' => 'Disetujui',
            'rejected' => 'Ditolak',
            'completed' => 'Selesai',
            'returned' => 'Dikembalikan',
        ];
        $statusStyles = [
            'pending' => 'bg-amber-100 text-amber-950 dark:bg-amber-950/80 dark:text-amber-200',
            'approved' => 'bg-emerald-100 text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200',
            'rejected' => 'bg-rose-100 text-rose-900 dark:bg-rose-950/80 dark:text-rose-200',
            'completed' => 'bg-stone-200 text-stone-800 dark:bg-stone-800 dark:text-stone-200',
            'returned' => 'bg-sky-100 text-sky-900 dark:bg-sky-950/80 dark:text-sky-200',
        ];
    @endphp

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-7xl space-y-10">
            @if (session('status'))
                <p role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 p-4 text-sm text-emerald-900 dark:border-emerald-800 dark:bg-emerald-950/60 dark:text-emerald-200">{{ session('status') }}</p>
            @endif

            @foreach ([
                ['title' => 'Permintaan transaksi masuk', 'subtitle' => 'Pengajuan dari pengguna lain untuk buku Anda', 'transactions' => $incomingTransactions, 'role' => 'owner'],
                ['title' => 'Permintaan transaksi keluar', 'subtitle' => 'Pengajuan yang Anda kirim ke pemilik buku', 'transactions' => $outgoingTransactions, 'role' => 'requester'],
            ] as $section)
                <section class="space-y-5">
                    <div class="flex flex-wrap items-end justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Transaksi</p>
                            <h2 class="mt-1 text-xl font-semibold text-stone-900 dark:text-stone-100">{{ $section['title'] }}</h2>
                            <p class="text-sm text-stone-600 dark:text-stone-400">{{ $section['subtitle'] }}</p>
                        </div>
                        <span class="rounded-full bg-white/80 px-3.5 py-1 text-sm font-semibold text-stone-700 dark:bg-stone-900 dark:text-stone-300">{{ $section['transactions']->total() }} transaksi</span>
                    </div>

                    @forelse ($section['transactions'] as $transaction)
                        @php
                            $number = ($section['transactions']->firstItem() ?? 1) + $loop->index;
                            $partner = $section['role'] === 'owner' ? $transaction->requester : $transaction->owner;
                        @endphp
                        <article class="space-y-4 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                            <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                                <div class="flex items-start gap-4">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gradient-to-br from-amber-100 to-emerald-100 text-sm font-bold text-emerald-950 dark:from-emerald-900 dark:to-amber-900/60 dark:text-emerald-100">
                                        #{{ $number }}
                                    </div>
                                    <div class="space-y-2">
                                        <h3 class="text-lg font-semibold text-stone-900 dark:text-stone-100">{{ $transaction->book->title }}</h3>
                                        <p class="text-sm text-stone-600 dark:text-stone-400">
                                            {{ $section['role'] === 'owner' ? 'Pemohon' : 'Pemilik' }}: <span class="font-medium text-stone-800 dark:text-stone-200">{{ $partner->name }}</span>
                                            · Meetup: {{ $transaction->meetup_location }}
                                        </p>
                                        @if ($transaction->offeredBook)
                                            <p class="text-sm text-stone-700 dark:text-stone-300">Buku ditawarkan: {{ $transaction->offeredBook->title }}</p>
                                        @endif
                                        @if ($transaction->return_date)
                                            <p class="text-sm text-stone-700 dark:text-stone-300">Tanggal kembali: {{ $transaction->return_date->format('d M Y') }}</p>
                                        @endif
                                        @if ($transaction->notes)
                                            <p class="max-w-3xl text-sm text-stone-600 dark:text-stone-400">{{ $transaction->notes }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-2">
                                            <span class="rounded-full bg-emerald-100 px-3 py-1 text-xs font-semibold text-emerald-900 dark:bg-emerald-950/80 dark:text-emerald-200">{{ $exchangeLabels[$transaction->book->exchange_type] }}</span>
                                            <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusStyles[$transaction->status] }}">{{ $statusLabels[$transaction->status] }}</span>
                                        </div>
                                    </div>
                                </div>

                                <a href="{{ route('chat.show', ['user' => $partner->id, 'book_id' => $transaction->book_id]) }}" class="inline-flex shrink-0 items-center justify-center rounded-xl border border-emerald-300 bg-white px-4 py-2 text-sm font-semibold text-emerald-900 shadow-sm transition hover:bg-emerald-50 dark:border-emerald-700 dark:bg-stone-800 dark:text-emerald-200 dark:hover:bg-stone-700">
                                    Chat {{ $partner->name }}
                                </a>
                            </div>

                            @if ($section['role'] === 'owner' && $transaction->status === 'pending')
                                <div class="flex flex-wrap gap-3 border-t border-emerald-100 pt-4 dark:border-stone-800">
                                    @foreach (['approved' => 'Setujui', 'rejected' => 'Tolak'] as $status => $label)
                                        <form method="POST" action="{{ route('book-transactions.status.update', $transaction) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="{{ $status }}">
                                            <button class="rounded-xl {{ $status === 'approved' ? 'bg-emerald-800 hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600' : 'bg-rose-800 hover:bg-rose-900 dark:bg-rose-700 dark:hover:bg-rose-600' }} px-4 py-2 text-sm font-semibold text-white transition" type="submit">{{ $label }}</button>
                                        </form>
                                    @endforeach
                                </div>
                            @elseif ($transaction->status === 'approved')
                                <div class="flex flex-wrap gap-3 border-t border-emerald-100 pt-4 dark:border-stone-800">
                                    @if ($transaction->book->exchange_type === 'borrow')
                                        @foreach (['returned' => 'Tandai dikembalikan', 'completed' => 'Selesaikan pinjaman'] as $status => $label)
                                            <form method="POST" action="{{ route('book-transactions.status.update', $transaction) }}">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="{{ $status }}">
                                                <button class="rounded-xl bg-emerald-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">{{ $label }}</button>
                                            </form>
                                        @endforeach
                                    @else
                                        <form method="POST" action="{{ route('book-transactions.status.update', $transaction) }}">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="completed">
                                            <button class="rounded-xl bg-emerald-800 px-4 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">Tandai selesai</button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </article>
                    @empty
                        <div class="rounded-2xl border border-emerald-200/70 bg-white/85 p-6 text-sm text-stone-600 backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85 dark:text-stone-400">Belum ada permintaan transaksi.</div>
                    @endforelse
                    {{ $section['transactions']->links() }}
                </section>
            @endforeach
        </div>
    </div>
</x-app-layout>
