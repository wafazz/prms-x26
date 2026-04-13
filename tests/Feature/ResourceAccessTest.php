<?php

namespace Tests\Feature;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResourceAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_silver_passenger_can_access_silver_resource(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->silver()->create();

        $this->actingAs($user)
            ->post(route('resources.use', $resource))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertDatabaseHas('resource_usages', [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
        ]);
    }

    public function test_silver_passenger_cannot_access_gold_resource(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->gold()->create();

        $this->actingAs($user)
            ->post(route('resources.use', $resource))
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertDatabaseMissing('resource_usages', [
            'user_id' => $user->id,
            'resource_id' => $resource->id,
        ]);
    }

    public function test_gold_passenger_can_access_silver_and_gold_resources(): void
    {
        $user = User::factory()->gold()->create();
        $silverResource = Resource::factory()->silver()->create();
        $goldResource = Resource::factory()->gold()->create();

        $this->actingAs($user)->post(route('resources.use', $silverResource));
        $this->actingAs($user)->post(route('resources.use', $goldResource));

        $this->assertDatabaseHas('resource_usages', ['resource_id' => $silverResource->id]);
        $this->assertDatabaseHas('resource_usages', ['resource_id' => $goldResource->id]);
    }

    public function test_gold_passenger_cannot_access_platinum_resource(): void
    {
        $user = User::factory()->gold()->create();
        $resource = Resource::factory()->platinum()->create();

        $this->actingAs($user)
            ->post(route('resources.use', $resource))
            ->assertSessionHas('error');
    }

    public function test_platinum_passenger_can_access_all_tiers(): void
    {
        $user = User::factory()->platinum()->create();
        $silver = Resource::factory()->silver()->create();
        $gold = Resource::factory()->gold()->create();
        $platinum = Resource::factory()->platinum()->create();

        $this->actingAs($user)->post(route('resources.use', $silver));
        $this->actingAs($user)->post(route('resources.use', $gold));
        $this->actingAs($user)->post(route('resources.use', $platinum));

        $this->assertEquals(3, $user->resourceUsages()->count());
    }

    public function test_guest_cannot_use_resource(): void
    {
        $resource = Resource::factory()->create();

        $this->post(route('resources.use', $resource))
            ->assertRedirect(route('login'));
    }

    public function test_resource_usage_records_timestamp(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->silver()->create();

        $this->actingAs($user)->post(route('resources.use', $resource));

        $usage = $user->resourceUsages()->first();
        $this->assertNotNull($usage->used_at);
    }

    public function test_resource_index_shows_all_resources(): void
    {
        $user = User::factory()->silver()->create();
        Resource::factory()->silver()->create(['name' => 'Food Stations']);
        Resource::factory()->gold()->create(['name' => 'Private Cabins']);

        $this->actingAs($user)
            ->get(route('resources.index'))
            ->assertOk()
            ->assertSeeText('Food Stations')
            ->assertSeeText('Private Cabins');
    }

    public function test_my_usage_shows_personal_history(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->silver()->create();

        $this->actingAs($user)->post(route('resources.use', $resource));

        $this->actingAs($user)
            ->get(route('resources.my-usage'))
            ->assertOk();
    }
}
