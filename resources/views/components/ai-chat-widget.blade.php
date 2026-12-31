<div
    x-data="{
        open: false,
        loading: false,
        input: '',
        messages: [
            {
                role: 'assistant',
                content: 'Halo! Saya Asisten AI TukarBacaan. Tanya saya untuk rekomendasi buku, analisis katalog, atau tips tukar/pinjam COD.',
                source: 'ai'
            }
        ],
        async send(preset = null) {
            const text = (preset ?? this.input).trim();
            if (!text || this.loading) return;

            this.messages.push({ role: 'user', content: text });
            if (preset === null) this.input = '';
            this.loading = true;
            this.$nextTick(() => this.scrollToBottom());

            try {
                const history = this.messages.slice(-9, -1).map(({ role, content }) => ({ role, content }));
                const response = await fetch('{{ route('ai.chat') }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                    },
                    body: JSON.stringify({ message: text, history })
                });

                if (!response.ok) {
                    throw new Error('Request failed');
                }

                const data = await response.json();
                this.messages.push({
                    role: 'assistant',
                    content: data.reply || 'Maaf, saya belum bisa memproses permintaan itu.',
                    source: data.source || 'ai'
                });
            } catch (e) {
                this.messages.push({
                    role: 'assistant',
                    content: 'Maaf, terjadi gangguan saat menghubungi asisten. Silakan coba lagi sebentar.',
                    source: 'local'
                });
            } finally {
                this.loading = false;
                this.$nextTick(() => this.scrollToBottom());
            }
        },
        scrollToBottom() {
            const box = this.$refs.chatScroll;
            if (box) box.scrollTop = box.scrollHeight;
        }
    }"
    class="fixed bottom-5 right-5 z-40"
>
    <div
        x-show="open"
        x-transition
        style="display: none;"
        class="mb-3 flex h-[30rem] w-[21rem] flex-col overflow-hidden rounded-2xl border border-emerald-200/80 bg-white/95 shadow-2xl backdrop-blur sm:w-[25rem] dark:border-emerald-800/60 dark:bg-stone-900/95"
    >
        <div class="flex items-center justify-between border-b border-emerald-200/70 bg-gradient-to-r from-amber-100/90 to-emerald-100/90 px-4 py-3 dark:border-emerald-900/50 dark:from-emerald-950/90 dark:to-amber-950/50">
            <div>
                <h2 class="text-sm font-semibold text-stone-900 dark:text-stone-100">Asisten AI TukarBacaan</h2>
                <p class="text-xs text-stone-600 dark:text-stone-300">Chat &amp; Analisis Katalog Gratis</p>
            </div>
            <button
                type="button"
                @click="open = false"
                aria-label="Tutup asisten AI"
                class="rounded-lg p-1.5 text-stone-600 transition hover:bg-white/60 dark:text-stone-300 dark:hover:bg-stone-800"
            >
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        <div class="flex flex-wrap gap-1.5 border-b border-emerald-100 bg-amber-50/40 px-3 py-2 dark:border-stone-800 dark:bg-stone-950/40">
            <button type="button" @click="send('Rekomendasikan buku yang tersedia di katalog')" class="rounded-full border border-emerald-200 bg-white px-2.5 py-1 text-xs font-medium text-emerald-900 transition hover:bg-emerald-50 dark:border-emerald-800/60 dark:bg-stone-800 dark:text-emerald-200 dark:hover:bg-stone-700">
                Rekomendasi buku
            </button>
            <button type="button" @click="send('Analisis statistik dan tren katalog saat ini')" class="rounded-full border border-emerald-200 bg-white px-2.5 py-1 text-xs font-medium text-emerald-900 transition hover:bg-emerald-50 dark:border-emerald-800/60 dark:bg-stone-800 dark:text-emerald-200 dark:hover:bg-stone-700">
                Analisis katalog
            </button>
            <button type="button" @click="send('Berikan tips aman tukar dan pinjam buku COD')" class="rounded-full border border-emerald-200 bg-white px-2.5 py-1 text-xs font-medium text-emerald-900 transition hover:bg-emerald-50 dark:border-emerald-800/60 dark:bg-stone-800 dark:text-emerald-200 dark:hover:bg-stone-700">
                Tips COD
            </button>
        </div>

        <div x-ref="chatScroll" class="flex-1 space-y-3 overflow-y-auto p-4 text-sm">
            <template x-for="(msg, index) in messages" :key="index">
                <div :class="msg.role === 'user' ? 'flex justify-end' : 'flex justify-start'">
                    <div
                        :class="msg.role === 'user'
                            ? 'max-w-[85%] rounded-2xl rounded-br-sm bg-emerald-800 px-3.5 py-2.5 text-white dark:bg-emerald-700'
                            : 'max-w-[85%] rounded-2xl rounded-bl-sm border border-emerald-200/70 bg-gradient-to-br from-amber-50 to-emerald-50/70 px-3.5 py-2.5 text-stone-800 dark:border-stone-700 dark:from-stone-800 dark:to-stone-800 dark:text-stone-100'"
                    >
                        <p class="whitespace-pre-line leading-relaxed" x-text="msg.content"></p>
                    </div>
                </div>
            </template>

            <div x-show="loading" class="flex justify-start">
                <div class="rounded-2xl rounded-bl-sm border border-emerald-200/70 bg-amber-50/80 px-3.5 py-2 text-xs text-stone-600 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-300">
                    Sedang menganalisis...
                </div>
            </div>
        </div>

        <form @submit.prevent="send()" class="flex items-center gap-2 border-t border-emerald-200/70 bg-white/90 p-3 dark:border-stone-800 dark:bg-stone-900/90">
            <input
                type="text"
                x-model="input"
                maxlength="1000"
                placeholder="Tanya rekomendasi atau analisis..."
                class="flex-1 rounded-xl border-emerald-200 bg-white text-sm text-stone-900 shadow-sm focus:border-emerald-700 focus:ring-emerald-700 dark:border-stone-700 dark:bg-stone-800 dark:text-stone-100 dark:placeholder-stone-400"
                :disabled="loading"
            >
            <button
                type="submit"
                :disabled="loading || !input.trim()"
                class="rounded-xl bg-emerald-800 px-3.5 py-2 text-sm font-semibold text-white transition hover:bg-emerald-900 disabled:opacity-50 dark:bg-emerald-700 dark:hover:bg-emerald-600"
            >
                Kirim
            </button>
        </form>
    </div>

    <button
        type="button"
        @click="open = !open"
        class="inline-flex items-center gap-2 rounded-full border border-emerald-300/80 bg-gradient-to-r from-emerald-800 to-emerald-700 px-4 py-3 text-sm font-semibold text-white shadow-lg transition hover:scale-105 hover:from-emerald-900 hover:to-emerald-800 dark:border-emerald-700"
    >
        <svg class="h-5 w-5 text-amber-300" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M12 3l1.9 4.5L18.5 9l-4.6 1.5L12 15l-1.9-4.5L5.5 9l4.6-1.5L12 3z" />
            <path d="M19 16l.9 2.1L22 19l-2.1.9L19 22l-.9-2.1L16 19l2.1-.9L19 16z" />
        </svg>
        <span>Tanya AI</span>
    </button>
</div>
