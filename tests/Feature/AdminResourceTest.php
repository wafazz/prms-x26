<?php

namespace Tests\Feature;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminResourceTest extends TestCase
{
    use RefreshDatabase;

    private User $crewLead;

    protected function setUp(): void
    {
        parent::setUp();
        $this->crewLead = User::factory()->crewLead()->create();
    }

    public function test_crew_lead_can_list_resources(): void
    {
        Resource::factory()->create(['name' => 'Food Stations']);

        $this->actingAs($this->crewLead)
            ->get(route('admin.resources.index'))
            ->assertOk()
            ->assertSeeText('Food Stations');
    }

    public function test_crew_lead_can_create_resource(): void
    {
        $this->actingAs($this->crewLead)
            ->post(route('admin.resources.store'), [
                'name' => 'Oxygen Tank',
                'description' => 'Emergency oxygen supply',
                'minimum_membership_level' => 'silver',
            ])
            ->assertRedirect(route('admin.resources.index'));

        $this->assertDatabaseHas('resources', ['name' => 'Oxygen Tank']);
    }

    public function test_crew_lead_can_update_resource(): void
    {
        $resource = Resource::factory()->silver()->create();

        $this->actingAs($this->crewLead)
            ->put(route('admin.resources.update', $resource), [
                'name' => 'Updated Resource',
                'description' => 'Updated description',
                'minimum_membership_level' => 'gold',
            ])
            ->assertRedirect(route('admin.resources.index'));

        $this->assertEquals('gold', $resource->fresh()->minimum_membership_level);
    }

    public function test_crew_lead_can_delete_resource(): void
    {
        $resource = Resource::factory()->create();

        $this->actingAs($this->crewLead)
            ->delete(route('admin.resources.destroy', $resource))
            ->assertRedirect(route('admin.resources.index'));

        $this->assertDatabaseMissing('resources', ['id' => $resource->id]);
    }

    public function test_passenger_cannot_manage_resources(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->actingAs($passenger)
            ->get(route('admin.resources.index'))
            ->assertForbidden();

        $this->actingAs($passenger)
            ->post(route('admin.resources.store'), [
                'name' => 'Hack',
                'minimum_membership_level' => 'silver',
            ])
            ->assertForbidden();
    }

    public function test_create_resource_validates_required_fields(): void
    {
        $this->actingAs($this->crewLead)
            ->post(route('admin.resources.store'), [])
            ->assertSessionHasErrors(['name', 'minimum_membership_level']);
    }
}
