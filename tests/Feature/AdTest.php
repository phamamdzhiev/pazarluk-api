<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\AdService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdTest extends TestCase
{
    use RefreshDatabase;

    private AdService $adService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->adService = app(AdService::class);
    }

    public function test_user_can_create_ad(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'sanctum')->postJson('/api/ads', [
            'title' => 'Test Ad',
            'description' => 'Test Description',
            'price' => 99.99,
            'is_active' => true,
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['data' => ['id', 'title', 'price']]);
        $this->assertDatabaseHas('ads', ['title' => 'Test Ad']);
    }

    public function test_service_creates_ad(): void
    {
        $user = User::factory()->create();

        $ad = $this->adService->createAd($user, [
            'title' => 'Service Test',
            'description' => 'Created via service',
            'price' => 49.99,
        ]);

        $this->assertEquals('Service Test', $ad->title);
        $this->assertEquals($user->id, $ad->user_id);
    }
}
