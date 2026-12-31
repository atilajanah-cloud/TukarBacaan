<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Book;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class AiAssistantControllerTest extends TestCase
{
    use RefreshDatabase;

    public function test_ai_chat_returns_remote_ai_reply_with_catalog_context(): void
    {
        $user = User::factory()->create(['name' => 'Jannah']);
        Book::query()->create([
            'user_id' => $user->id,
            'title' => 'Laskar Pelangi',
            'author' => 'Andrea Hirata',
            'condition' => 'Baik',
            'exchange_type' => 'swap',
            'status' => 'available',
            'area' => 'Bandung',
        ]);

        Http::fake([
            '*' => Http::response([
                'choices' => [
                    ['message' => ['content' => 'Saya merekomendasikan Laskar Pelangi di area Bandung.']],
                ],
            ], 200),
        ]);

        $response = $this->actingAs($user)->postJson(route('ai.chat'), [
            'message' => 'Rekomendasikan buku dong',
        ]);

        $response->assertOk()
            ->assertJson([
                'reply' => 'Saya merekomendasikan Laskar Pelangi di area Bandung.',
                'source' => 'ai',
            ]);
    }

    public function test_ai_chat_falls_back_to_local_analysis_when_api_fails(): void
    {
        $user = User::factory()->create();
        Book::query()->create([
            'user_id' => $user->id,
            'title' => 'Bumi Manusia',
            'author' => 'Pramoedya Ananta Toer',
            'condition' => 'Baik',
            'exchange_type' => 'borrow',
            'status' => 'available',
            'area' => 'Jakarta',
        ]);

        Http::fake([
            '*' => Http::response([], 503),
        ]);

        $response = $this->postJson(route('ai.chat'), [
            'message' => 'Analisis statistik katalog',
        ]);

        $response->assertOk()
            ->assertJsonPath('source', 'local')
            ->assertSee('Analisis Katalog TukarBacaan');
    }
}
