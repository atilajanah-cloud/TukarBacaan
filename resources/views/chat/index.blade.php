<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Komunikasi COD</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Chat antar pengguna</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('transactions.index') }}">Transaksi</a>
                <a class="rounded-full border border-emerald-200/80 bg-gradient-to-r from-amber-100 to-emerald-100 px-4 py-2 text-emerald-950 dark:border-emerald-700/60 dark:from-emerald-900/70 dark:to-amber-900/40 dark:text-emerald-100" href="{{ route('chat.index') }}">Chat</a>
            </nav>
        </div>
    </x-slot>

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl space-y-5">
            @forelse ($conversations as $conv)
                <a href="{{ route('chat.show', $conv['partner']) }}" class="flex items-center justify-between gap-4 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm transition hover:-translate-y-0.5 hover:shadow-md dark:border-emerald-900/50 dark:bg-stone-900/85">
                    <div class="min-w-0 flex-1 space-y-1">
                        <div class="flex items-center gap-2">
                            <h2 class="text-base font-semibold text-stone-900 dark:text-stone-100">{{ $conv['partner']->name }}</h2>
                            @if ($conv['unread_count'] > 0)
                                <span class="rounded-full bg-emerald-800 px-2 py-0.5 text-xs font-semibold text-white dark:bg-emerald-600">{{ $conv['unread_count'] }} baru</span>
                            @endif
                        </div>
                        @if ($conv['latest']->book)
                            <p class="text-xs font-medium text-emerald-800 dark:text-emerald-300">Buku: {{ $conv['latest']->book->title }}</p>
                        @endif
                        <p class="truncate text-sm text-stone-600 dark:text-stone-400">{{ $conv['latest']->body }}</p>
                    </div>
                    <span class="shrink-0 text-xs text-stone-500 dark:text-stone-400">{{ $conv['latest']->created_at->diffForHumans() }}</span>
                </a>
            @empty
                <div class="rounded-2xl border border-emerald-200/70 bg-white/85 p-8 text-center backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                    <p class="text-sm text-stone-600 dark:text-stone-400">Belum ada percakapan. Buka detail buku atau halaman Transaksi untuk mulai chat dengan pemilik atau pemohon buku.</p>
                </div>
            @endforelse
        </div>
    </div>
</x-app-layout>
