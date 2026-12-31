<section class="space-y-5 rounded-2xl border border-emerald-200/70 bg-white/85 p-5 shadow-sm backdrop-blur-sm sm:p-7 dark:border-emerald-900/50 dark:bg-stone-900/85">
    <div>
        <p class="text-sm font-semibold uppercase tracking-wide text-emerald-800 dark:text-emerald-300">Tambah koleksi</p>
        <h2 class="mt-1 text-xl font-semibold text-stone-900 dark:text-stone-100">Daftarkan buku untuk dibagikan</h2>
    </div>

    <form method="POST" action="{{ route('books.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 gap-4 md:grid-cols-2">
        @csrf
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="title">
            Judul buku
            <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="title" name="title" value="{{ old('title') }}" maxlength="255" required>
        </label>
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="author">
            Penulis
            <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="author" name="author" value="{{ old('author') }}" maxlength="255" required>
        </label>
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="condition">
            Kondisi buku
            <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="condition" name="condition" value="{{ old('condition') }}" maxlength="255" placeholder="Contoh: baik, sampul sedikit terlipat" required>
        </label>
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="exchange_type">
            Jenis sirkulasi
            <select class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100" id="exchange_type" name="exchange_type" required>
                <option value="swap" @selected(old('exchange_type') === 'swap')>Tukar / barter</option>
                <option value="borrow" @selected(old('exchange_type') === 'borrow')>Pinjam</option>
                <option value="donate" @selected(old('exchange_type') === 'donate')>Donasi</option>
            </select>
        </label>
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="area">
            Area / lokasi COD
            <input class="mt-1 w-full rounded-xl border-emerald-200 bg-white/90 text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400" id="area" name="area" value="{{ old('area') }}" maxlength="255" placeholder="Contoh: Bandung, Dago" required>
        </label>
        <label class="block text-sm font-medium text-stone-700 dark:text-stone-300" for="cover_image">
            Foto sampul (opsional, JPG/PNG/WEBP maks. 2 MB)
            <input class="mt-2 block w-full text-sm text-stone-700 dark:text-stone-300 file:mr-3 file:rounded-full file:border-0 file:bg-gradient-to-r file:from-amber-100 file:to-emerald-100 file:px-4 file:py-2 file:font-semibold file:text-emerald-950 hover:file:opacity-90 dark:file:from-emerald-900 dark:file:to-amber-900/60 dark:file:text-emerald-100" id="cover_image" type="file" name="cover_image" accept="image/jpeg,image/png,image/webp">
        </label>
        <div class="flex items-end md:col-span-2">
            <button class="rounded-xl bg-emerald-800 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-emerald-900 dark:bg-emerald-700 dark:hover:bg-emerald-600" type="submit">Simpan buku</button>
        </div>
    </form>
</section>
