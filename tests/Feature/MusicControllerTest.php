<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Music;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

class MusicControllerTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar usuário admin para testes autenticados
        $this->admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
        ]);
    }

    /** @test */
    public function it_can_list_musics_with_top5_and_pagination()
    {
        // Criar músicas de teste
        Music::factory()->count(10)->create(['approved' => true]);

        $response = $this->getJson('/api/musics');

        $response->assertStatus(200)
                 ->assertJsonStructure([
                     'success',
                     'data' => [
                         'top5',
                         'others' => [
                             'data',
                             'current_page',
                             'per_page',
                             'total'
                         ]
                     ]
                 ]);

        $this->assertCount(5, $response->json('data.top5'));
    }

    /** @test */
    public function it_can_show_approved_music_details()
    {
        $music = Music::factory()->create(['approved' => true]);

        $response = $this->getJson("/api/musics/{$music->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'data' => [
                         'id' => $music->id,
                         'titulo' => $music->titulo,
                         'youtube_id' => $music->youtube_id,
                     ]
                 ]);
    }

    /** @test */
    public function it_returns_404_for_unapproved_music()
    {
        $music = Music::factory()->create(['approved' => false]);

        $response = $this->getJson("/api/musics/{$music->id}");

        $response->assertStatus(404)
                 ->assertJson([
                     'success' => false,
                     'message' => 'Música não encontrada'
                 ]);
    }

    /** @test */
    public function authenticated_admin_can_create_music()
    {
        Sanctum::actingAs($this->admin);

        $musicData = [
            'titulo' => 'Nova Música Teste',
            'visualizacoes' => 100000,
            'youtube_id' => 'test123',
            'thumb' => 'https://example.com/thumb.jpg',
        ];

        $response = $this->postJson('/api/admin/musics', $musicData);

        $response->assertStatus(201)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Música criada com sucesso',
                     'data' => [
                         'titulo' => 'Nova Música Teste',
                         'approved' => true,
                     ]
                 ]);

        $this->assertDatabaseHas('musics', $musicData);
    }

    /** @test */
    public function it_validates_music_creation_data()
    {
        Sanctum::actingAs($this->admin);

        $response = $this->postJson('/api/admin/musics', []);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['titulo', 'visualizacoes', 'youtube_id', 'thumb']);
    }

    /** @test */
    public function authenticated_admin_can_update_music()
    {
        Sanctum::actingAs($this->admin);

        $music = Music::factory()->create();

        $updateData = [
            'titulo' => 'Título Atualizado',
            'visualizacoes' => 200000,
        ];

        $response = $this->putJson("/api/admin/musics/{$music->id}", $updateData);

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Música atualizada com sucesso',
                     'data' => [
                         'titulo' => 'Título Atualizado',
                         'visualizacoes' => 200000,
                     ]
                 ]);

        $this->assertDatabaseHas('musics', $updateData);
    }

    /** @test */
    public function authenticated_admin_can_delete_music()
    {
        Sanctum::actingAs($this->admin);

        $music = Music::factory()->create();

        $response = $this->deleteJson("/api/admin/musics/{$music->id}");

        $response->assertStatus(200)
                 ->assertJson([
                     'success' => true,
                     'message' => 'Música removida com sucesso'
                 ]);

        $this->assertDatabaseMissing('musics', ['id' => $music->id]);
    }

    /** @test */
    public function unauthenticated_user_cannot_create_music()
    {
        $musicData = [
            'titulo' => 'Nova Música Teste',
            'visualizacoes' => 100000,
            'youtube_id' => 'test123',
            'thumb' => 'https://example.com/thumb.jpg',
        ];

        $response = $this->postJson('/api/admin/musics', $musicData);

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_update_music()
    {
        $music = Music::factory()->create();

        $updateData = ['titulo' => 'Título Atualizado'];

        $response = $this->putJson("/api/admin/musics/{$music->id}", $updateData);

        $response->assertStatus(401);
    }

    /** @test */
    public function unauthenticated_user_cannot_delete_music()
    {
        $music = Music::factory()->create();

        $response = $this->deleteJson("/api/admin/musics/{$music->id}");

        $response->assertStatus(401);
    }
}
