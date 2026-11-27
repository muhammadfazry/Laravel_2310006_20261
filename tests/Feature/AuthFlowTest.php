<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_can_log_in_with_the_same_credentials(): void
    {
        $email = 'dedek@example.test';
        $password = 'secret123';

        $this->postJson('/api/register', [
            'name' => 'Dedek',
            'email' => $email,
            'no_hp' => '08123456789',
            'password' => $password,
            'password_confirmation' => $password,
        ])
            ->assertCreated()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('users', [
            'email' => $email,
            'no_hp' => '08123456789',
        ]);

        $this->postJson('/api/login', [
            'email' => $email,
            'password' => $password,
        ])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('user.email', $email);
    }

    public function test_authenticated_photo_upload_route_validates_a_missing_file(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/profile/photo')
            ->assertUnprocessable()
            ->assertJsonValidationErrors('foto');
    }

    public function test_authenticated_user_can_upload_a_profile_photo(): void
    {
        Storage::fake('public');
        Sanctum::actingAs(User::factory()->create());

        $response = $this->postJson('/api/profile/photo', [
            'foto' => UploadedFile::fake()->image('avatar.png'),
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true);

        $photoPath = $response->json('user.foto');
        Storage::disk('public')->assertExists($photoPath);

        $this->get('/api/profile-photos/'.basename($photoPath))
            ->assertOk()
            ->assertHeader('content-type', 'image/webp');
    }
}
