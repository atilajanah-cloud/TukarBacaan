<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Percakapan</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Chat dengan {{ $partner->name }}</h1>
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
        <div class="mx-auto max-w-3xl space-y-6">
            <div>
                <a href="{{ route('chat.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-800 hover:underline dark:text-emerald-300">
                    &larr; Semua percakapan
                </a>
            </div>

            @if ($book)
                <div class="flex items-center justify-between gap-4 rounded-2xl border border-emerald-200/70 bg-gradient-to-r from-amber-50 to-emerald-50 p-4 dark:border-emerald-800/50 dark:from-emerald-950/60 dark:to-stone-900">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Membahas buku</p>
                        <p class="text-sm font-semibold text-stone-900 dark:text-stone-100">{{ $book->title }} · {{ $book->author }}</p>
                    </div>
                    <a href="{{ route('books.show', $book) }}" class="text-xs font-semibold text-emerald-800 hover:underline dark:text-emerald-300">Lihat buku</a>
                </div>
            @endif

            <div class="flex flex-col overflow-hidden rounded-2xl border border-emerald-200/70 bg-white/85 shadow-sm backdrop-blur-sm dark:border-emerald-900/50 dark:bg-stone-900/85">
                <div class="max-h-[28rem] space-y-3 overflow-y-auto p-5">
                    @forelse ($messages as $msg)
                        @php
                            $isMine = $msg->sender_id === auth()->id();
                        @endphp
                        <div class="flex {{ $isMine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-[80%] rounded-2xl px-4 py-2.5 text-sm {{ $isMine ? 'rounded-br-sm bg-emerald-800 text-white dark:bg-emerald-700' : 'rounded-bl-sm border border-emerald-200/70 bg-amber-50/80 text-stone-900 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100' }}">
                                @if ($msg->book)
                                    <p class="mb-1 text-xs font-semibold {{ $isMine ? 'text-amber-200' : 'text-emerald-800 dark:text-emerald-300' }}">Tentang: {{ $msg->book->title }}</p>
                                @endif
                                <p class="whitespace-pre-line leading-relaxed">{{ $msg->body }}</p>
                                <p class="mt-1 text-[11px] {{ $isMine ? 'text-emerald-200' : 'text-stone-500 dark:text-stone-400' }}">{{ $msg->created_at->format('d M H:i') }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="py-8 text-center text-sm text-stone-500 dark:text-stone-400">Mulai percakapan dengan {{ $partner->name }} untuk memastikan detail buku atau lokasi COD.</p>
                    @endforelse
                </div>

                <form method="POST" action="{{ route('chat.store', $partner) }}" class="flex items-center gap-3 border-t border-emerald-200/70 bg-white/90 p-4 dark:border-stone-800 dark:bg-stone-900/90">
                    @csrf
                    @if ($book)
                        <input type="hidden" name="book_id" value="{{ $book->id }}">
                    @endif
                    <input
                        type="text"
                        name="body"
                        maxlength="2000"
                        placeholder="Tulis pesan untuk {{ $partner->name }}..."
                        required
                        class="flex-1 rounded-xl border-emerald-200 bg-white text-sm text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400"
                    >
                    <button type="submit" class="rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600">
                        Kirim
                    </button>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
