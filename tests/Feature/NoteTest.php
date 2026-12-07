<?php

namespace Tests\Feature;

use App\Models\Note;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Symfony\Component\HttpFoundation\Response;
use Tests\TestCase;

class NoteTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_user_cannot_access_notes(): void
    {
        $response = $this->getJson('/api/notes');

        $response->assertStatus(Response::HTTP_UNAUTHORIZED);
    }

    public function test_authenticated_user_can_create_note(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'title' => 'Important Architecture Meeting',
            'content' => 'Discuss microservices vs monolith',
            'is_pinned' => true,
        ];

        $response = $this->postJson('/api/notes', $payload);

        $response->assertStatus(Response::HTTP_CREATED)
            ->assertJsonPath('data.title', 'Important Architecture Meeting')
            ->assertJsonPath('data.is_pinned', true);

        $this->assertDatabaseHas('notes', [
            'user_id' => $user->id,
            'title' => 'Important Architecture Meeting',
        ]);
    }

    public function test_user_only_sees_their_own_notes(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();

        Note::factory()->count(2)->create(['user_id' => $userA->id]);
        Note::factory()->create(['user_id' => $userB->id]);

        Sanctum::actingAs($userA);

        $response = $this->getJson('/api/notes');

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonCount(2, 'data');
    }

    public function test_user_can_update_their_note(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id, 'title' => 'Old Title']);

        Sanctum::actingAs($user);

        $response = $this->putJson("/api/notes/{$note->id}", [
            'title' => 'Updated Title',
        ]);

        $response->assertStatus(Response::HTTP_OK)
            ->assertJsonPath('data.title', 'Updated Title');

        $this->assertDatabaseHas('notes', [
            'id' => $note->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_user_can_delete_their_note(): void
    {
        $user = User::factory()->create();
        $note = Note::factory()->create(['user_id' => $user->id]);

        Sanctum::actingAs($user);

        $response = $this->deleteJson("/api/notes/{$note->id}");

        $response->assertStatus(Response::HTTP_NO_CONTENT);

        $this->assertDatabaseMissing('notes', [
            'id' => $note->id,
        ]);
    }

    public function test_user_cannot_access_or_modify_another_users_note(): void
    {
        $userA = User::factory()->create();
        $userB = User::factory()->create();
        $noteB = Note::factory()->create(['user_id' => $userB->id]);

        Sanctum::actingAs($userA);

        $viewResponse = $this->getJson("/api/notes/{$noteB->id}");
        $viewResponse->assertStatus(Response::HTTP_FORBIDDEN);

        $deleteResponse = $this->deleteJson("/api/notes/{$noteB->id}");
        $deleteResponse->assertStatus(Response::HTTP_FORBIDDEN);
    }
}