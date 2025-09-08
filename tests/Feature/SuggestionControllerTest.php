<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Suggestion;
use App\Models\User;
use App\Services\YouTubeService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Mockery;

class SuggestionControllerTest extends TestCase
{
    use RefreshDatabase;

    protected $admin;
    protected $youtubeService;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar usuário admin para testes autenticados
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);

        // Mock do YouTubeService
        $this->youtubeService = Mockery::mock(YouTubeService::class);
        $this->app->instance(YouTubeService::class, $this->youtubeService);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    /** @test */
    public function authenticated_admin_can_list_suggestions()
    {
        Sanctum::actingAs($this->admin);

        Suggestion::factory()->count(5)->create();

        $response = $this->getJson('/api/admin/suggestions');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'data',
                         'current_page',
                         'per_page',
                         'total'
                     ]
                 ]);

        $this->assertCount(5, $response->json('data.data'));
    }

    /** @test */
    public function it_can_filter_suggestions_by_status()
    {
        Sanctum::actingAs($this->admin);

        Suggestion::factory()->count(3)->create(['status' => 'pending']);
        Suggestion::factory()->count(2)->create(['status' => 'approved']);

        $response = $this->getJson('/api/admin/suggestions?status=pending');

        $response->assertStatus(200);
        $this->assertCount(3, $response->json('data.data'));
    }

    /** @test */
    public function it_can_create_suggestion_with_valid_youtube_url()
    {
        $this->youtubeService
            ->shouldReceive('isValidYouTubeUrl')
            ->once()
            ->andReturn(true);

        $this->youtubeService
            ->shouldReceive('extractVideoId')
            ->once()
            ->andReturn('test123');

        $this->youtubeService
            ->shouldReceive('getVideoInfo')
            ->once()
            ->andReturn([
                'titulo' => 'Test Video',
                'visualizacoes' => 100000,
                'youtube_id' => 'test123',
                'thumb' => 'https://example.com/thumb.jpg',
            ]);

        $suggestionData = [
            'url' => 'https://www.youtube.com/watch?v=test123'
        ];

        $response = $this->postJson('/api/suggestions', $suggestionData);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Sugestão enviada com sucesso! Aguarde a aprovação.',
                     'data' => [
                         'titulo' => 'Test Video',
                         'status' => 'pending',
                     ]
                 ]);

        $this->assertDatabaseHas('suggestions', [
            'titulo' => 'Test Video',
            'youtube_id' => 'test123',
            'status' => 'pending'
        ]);
    }

    /** @test */
    public function it_validates_youtube_url()
    {
        $response = $this->postJson('/api/suggestions', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['url']);
    }

    /** @test */
    public function it_rejects_invalid_youtube_url()
    {
        $this->youtubeService
            ->shouldReceive('isValidYouTubeUrl')
            ->once()
            ->andReturn(false);

        $suggestionData = [
            'url' => 'https://invalid-url.com'
        ];

        $response = $this->postJson('/api/suggestions', $suggestionData);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'URL do YouTube inválida'
                 ]);
    }

    /** @test */
    public function it_prevents_duplicate_suggestions()
    {
        Suggestion::factory()->create(['youtube_id' => 'test123']);

        $this->youtubeService
            ->shouldReceive('isValidYouTubeUrl')
            ->once()
            ->andReturn(true);

        $this->youtubeService
            ->shouldReceive('extractVideoId')
            ->once()
            ->andReturn('test123');

        $suggestionData = [
            'url' => 'https://www.youtube.com/watch?v=test123'
        ];

        $response = $this->postJson('/api/suggestions', $suggestionData);

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Este vídeo já foi sugerido anteriormente'
                 ]);
    }

    /** @test */
    public function authenticated_admin_can_show_suggestion_details()
    {
        Sanctum::actingAs($this->admin);

        $suggestion = Suggestion::factory()->create();

        $response = $this->getJson("/api/admin/suggestions/{$suggestion->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'id' => $suggestion->id,
                         'titulo' => $suggestion->titulo,
                     ]
                 ]);
    }

    /** @test */
    public function authenticated_admin_can_approve_pending_suggestion()
    {
        Sanctum::actingAs($this->admin);

        $suggestion = Suggestion::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/admin/suggestions/{$suggestion->id}/approve");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Sugestão aprovada com sucesso'
                 ]);

        $this->assertDatabaseHas('suggestions', [
            'id' => $suggestion->id,
            'status' => 'approved'
        ]);
    }

    /** @test */
    public function it_cannot_approve_already_processed_suggestion()
    {
        Sanctum::actingAs($this->admin);

        $suggestion = Suggestion::factory()->create(['status' => 'approved']);

        $response = $this->putJson("/api/admin/suggestions/{$suggestion->id}/approve");

        $response->assertStatus(422)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Esta sugestão já foi processada'
                 ]);
    }

    /** @test */
    public function authenticated_admin_can_reject_pending_suggestion()
    {
        Sanctum::actingAs($this->admin);

        $suggestion = Suggestion::factory()->create(['status' => 'pending']);

        $rejectData = [
            'reason' => 'Conteúdo inadequado'
        ];

        $response = $this->putJson("/api/admin/suggestions/{$suggestion->id}/reject", $rejectData);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Sugestão rejeitada'
                 ]);

        $this->assertDatabaseHas('suggestions', [
            'id' => $suggestion->id,
            'status' => 'rejected'
        ]);
    }

    /** @test */
    public function authenticated_admin_can_delete_suggestion()
    {
        Sanctum::actingAs($this->admin);

        $suggestion = Suggestion::factory()->create();

        $response = $this->deleteJson("/api/admin/suggestions/{$suggestion->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Sugestão removida com sucesso'
                 ]);

        $this->assertDatabaseMissing('suggestions', ['id' => $suggestion->id]);
    }

    /** @test */
    public function unauthenticated_user_cannot_access_admin_suggestions()
    {
        $response = $this->getJson('/api/admin/suggestions');

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_approve_suggestion()
    {
        $suggestion = Suggestion::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/admin/suggestions/{$suggestion->id}/approve");

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_reject_suggestion()
    {
        $suggestion = Suggestion::factory()->create(['status' => 'pending']);

        $response = $this->putJson("/api/admin/suggestions/{$suggestion->id}/reject");

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_delete_suggestion()
    {
        $suggestion = Suggestion::factory()->create();

        $response = $this->deleteJson("/api/admin/suggestions/{$suggestion->id}");

        $response->assertStatus(401);
    }
}
