<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-5">
            <div>
                <p class="text-sm font-semibold uppercase tracking-[0.18em] text-emerald-800 dark:text-emerald-300">Bagikan bacaan</p>
                <h1 class="mt-1 text-2xl font-semibold text-stone-900 dark:text-stone-100">Daftarkan buku baru</h1>
            </div>
            <nav aria-label="Navigasi utama" class="flex flex-wrap items-center gap-3 text-sm font-medium">
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('books.my') }}">Buku saya</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('transactions.index') }}">Transaksi</a>
                <a class="rounded-full px-4 py-2 text-stone-700 hover:bg-emerald-50 dark:text-stone-300 dark:hover:bg-stone-800" href="{{ route('chat.index') }}">Chat</a>
            </nav>
        </div>
    </x-slot>

    <div class="min-h-screen px-4 py-8 sm:px-6 lg:px-8">
        <div class="mx-auto max-w-4xl space-y-6">
            <div>
                <a href="{{ route('books.my') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-emerald-800 hover:underline dark:text-emerald-300">
                    &larr; Kembali ke Buku saya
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

            @include('catalog.partials.book-form')
        </div>
    </div>
</x-app-layout>
