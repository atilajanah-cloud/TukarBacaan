<?php

namespace App\Services;

use App\Models\Book;
use App\Models\User;
use Illuminate\Support\Facades\Http;
use Throwable;

class AiAssistantService
{
    /**
     * @param  array<int, array{role: string, content: string}>  $history
     * @return array{reply: string, source: string}
     */
    public function reply(string $message, array $history = [], ?User $user = null): array
    {
        $context = $this->buildCatalogContext($user);
        $systemPrompt = $this->buildSystemPrompt($context);

        $messages = [
            ['role' => 'system', 'content' => $systemPrompt],
        ];

        foreach (array_slice($history, -8) as $item) {
            if (! in_array($item['role'] ?? '', ['user', 'assistant'], true)) {
                continue;
            }

            $content = trim((string) ($item['content'] ?? ''));
            if ($content !== '') {
                $messages[] = [
                    'role' => $item['role'],
                    'content' => mb_substr($content, 0, 1000),
                ];
            }
        }

        $messages[] = ['role' => 'user', 'content' => $message];

        $remoteReply = $this->callFreeAiApi($messages);

        if ($remoteReply !== null) {
            return [
                'reply' => $remoteReply,
                'source' => 'ai',
            ];
        }

        return [
            'reply' => $this->buildLocalFallbackReply($message, $context),
            'source' => 'local',
        ];
    }

    /**
     * @param  array<int, array{role: string, content: string}>  $messages
     */
    private function callFreeAiApi(array $messages): ?string
    {
        $url = (string) config('services.ai.url');
        $key = config('services.ai.key');
        $model = (string) config('services.ai.model', 'openai');

        if ($url === '') {
            return null;
        }

        try {
            $request = Http::timeout(20)->acceptJson();

            if (is_string($key) && $key !== '') {
                $request = $request->withToken($key);
            }

            $response = $request->post($url, [
                'model' => $model,
                'messages' => $messages,
                'temperature' => 0.7,
                'max_tokens' => 500,
            ]);

            if (! $response->successful()) {
                return null;
            }

            $content = data_get($response->json(), 'choices.0.message.content');

            if (! is_string($content) || trim($content) === '') {
                return null;
            }

            return trim($content);
        } catch (Throwable) {
            return null;
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function buildCatalogContext(?User $user): array
    {
        $availableBooks = Book::query()
            ->with('user:id,name')
            ->where('status', 'available')
            ->latest()
            ->take(15)
            ->get();

        $exchangeCounts = Book::query()
            ->where('status', 'available')
            ->selectRaw('exchange_type, COUNT(*) as total')
            ->groupBy('exchange_type')
            ->pluck('total', 'exchange_type')
            ->all();

        $topAreas = Book::query()
            ->where('status', 'available')
            ->selectRaw('area, COUNT(*) as total')
            ->groupBy('area')
            ->orderByDesc('total')
            ->take(5)
            ->pluck('total', 'area')
            ->all();

        return [
            'total_available' => Book::query()->where('status', 'available')->count(),
            'exchange_counts' => $exchangeCounts,
            'top_areas' => $topAreas,
            'books' => $availableBooks->map(fn (Book $book): array => [
                'title' => $book->title,
                'author' => $book->author,
                'exchange_type' => $book->exchange_type,
                'condition' => $book->condition,
                'area' => $book->area,
                'owner' => $book->user?->name ?? 'Pengguna',
            ])->all(),
            'user' => $user ? [
                'name' => $user->name,
                'points' => $user->points,
                'owned_books_count' => $user->books()->count(),
            ] : null,
        ];
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function buildSystemPrompt(array $context): string
    {
        $exchangeLabels = ['swap' => 'Tukar/barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];

        $bookLines = collect($context['books'])->map(function (array $book) use ($exchangeLabels): string {
            $type = $exchangeLabels[$book['exchange_type']] ?? $book['exchange_type'];

            return "- \"{$book['title']}\" oleh {$book['author']} ({$type}, kondisi: {$book['condition']}, area: {$book['area']}, pemilik: {$book['owner']})";
        })->implode("\n");

        if ($bookLines === '') {
            $bookLines = '- Belum ada buku tersedia di katalog saat ini.';
        }

        $userInfo = $context['user']
            ? "Pengguna aktif: {$context['user']['name']} (poin reputasi: {$context['user']['points']}, jumlah buku didaftarkan: {$context['user']['owned_books_count']})."
            : 'Pengguna belum login (pengunjung katalog).';

        return <<<PROMPT
Kamu adalah Asisten AI TukarBacaan, platform berbagi, tukar, pinjam, dan donasi buku secara COD.
Jawablah dengan ramah, ringkas, dan jelas dalam Bahasa Indonesia.
Gunakan data katalog nyata di bawah ini saat merekomendasikan buku atau melakukan analisis. Jangan mengarang judul buku yang tidak ada di daftar jika ditanya stok katalog.

Statistik Katalog TukarBacaan:
- Total buku tersedia: {$context['total_available']}
- Sebaran jenis (swap/borrow/donate): {$this->formatKeyValue($context['exchange_counts'])}
- Area teratas: {$this->formatKeyValue($context['top_areas'])}
- {$userInfo}

Daftar buku tersedia terbaru:
{$bookLines}
PROMPT;
    }

    /**
     * @param  array<string, mixed>  $context
     */
    private function buildLocalFallbackReply(string $message, array $context): string
    {
        $lower = mb_strtolower($message);
        $exchangeLabels = ['swap' => 'Tukar/barter', 'borrow' => 'Pinjam', 'donate' => 'Donasi'];
        $books = $context['books'];

        if (str_contains($lower, 'analisis') || str_contains($lower, 'statistik') || str_contains($lower, 'tren')) {
            $swap = $context['exchange_counts']['swap'] ?? 0;
            $borrow = $context['exchange_counts']['borrow'] ?? 0;
            $donate = $context['exchange_counts']['donate'] ?? 0;
            $areas = $this->formatKeyValue($context['top_areas']);

            return "Analisis Katalog TukarBacaan saat ini:\n"
                ."• Total buku tersedia: {$context['total_available']} buku\n"
                ."• Rincian sirkulasi: Tukar ({$swap}), Pinjam ({$borrow}), Donasi ({$donate})\n"
                ."• Area teraktif: {$areas}";
        }

        if (str_contains($lower, 'tips') || str_contains($lower, 'cod') || str_contains($lower, 'aman')) {
            return "Tips aman tukar/pinjam buku COD di TukarBacaan:\n"
                ."1. Pilih titik temu di tempat umum yang ramai (kafe, perpustakaan, taman kota, atau kampus).\n"
                ."2. Cek kesesuaian kondisi buku dengan deskripsi sebelum serah terima.\n"
                ."3. Untuk buku pinjaman, sepakati tanggal kembali dengan jelas di catatan pengajuan.";
        }

        if (empty($books)) {
            return 'Saat ini belum ada buku yang tersedia di katalog. Anda bisa menjadi yang pertama mendaftarkan buku melalui form di Dashboard atau halaman Buku saya!';
        }

        $matched = collect($books)->filter(function (array $book) use ($lower): bool {
            return str_contains(mb_strtolower($book['title']), $lower)
                || str_contains(mb_strtolower($book['author']), $lower)
                || str_contains(mb_strtolower($book['area']), $lower);
        })->take(3);

        $picked = $matched->isNotEmpty() ? $matched : collect($books)->take(3);

        $list = $picked->map(function (array $book) use ($exchangeLabels): string {
            $type = $exchangeLabels[$book['exchange_type']] ?? $book['exchange_type'];

            return "• {$book['title']} oleh {$book['author']} ({$type} · {$book['area']})";
        })->implode("\n");

        return "Berikut rekomendasi buku yang tersedia di TukarBacaan:\n{$list}\n\nAnda dapat mencarinya langsung di halaman Katalog untuk mengajukan transaksi.";
    }

    /**
     * @param  array<string|int, int|string>  $items
     */
    private function formatKeyValue(array $items): string
    {
        if ($items === []) {
            return 'belum ada data';
        }

        return collect($items)
            ->map(fn ($count, $key): string => "{$key}: {$count}")
            ->implode(', ');
    }
}
