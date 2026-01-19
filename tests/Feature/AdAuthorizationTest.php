<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Ad;
use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function user_can_update_own_ad()
    {
        $user = User::factory()->create();
        $ad = Ad::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->putJson("/api/ads/{$ad}", [
                'title' => 'Updated Title',
                'description' => 'Updated Description',
                'price' => 500.00,
            ]);

        $response->assertOk();
        $this->assertDatabaseHas('ads', [
            'id' => $ad->id,
            'title' => 'Updated Title',
        ]);
    }

    public function user_cannot_update_others_ad()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ad = Ad::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($anotherUser, 'sanctum')
            ->putJson("/api/ads/{$ad}", [
                'title' => 'Hacked Title',
                'description' => 'Hacked',
                'price' => 1.00,
            ]);

        $response->assertForbidden(); // 403
    }

    public function user_can_delete_own_ad()
    {
        $user = User::factory()->create();
        $ad = Ad::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson("/api/ads/{$ad}");

        $response->assertOk();
        $this->assertSoftDeleted('ads', ['id' => $ad->id]);
    }

    public function user_cannot_delete_others_ad()
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();
        $ad = Ad::factory()->create(['user_id' => $user->id]);

        $response = $this->actingAs($anotherUser, 'sanctum')
            ->deleteJson("/api/ads/{$ad}");

        $response->assertForbidden();
        $this->assertDatabaseHas('ads', ['id' => $ad->id]);
    }

    public function guest_cannot_update_ad()
    {
        $ad = Ad::factory()->create();

        $response = $this->putJson("/api/ads/{$ad}", [
            'title' => 'Guest Title',
        ]);

        $response->assertUnauthorized(); // 401
    }
}
