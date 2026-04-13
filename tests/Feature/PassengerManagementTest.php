<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PassengerManagementTest extends TestCase
{
    use RefreshDatabase;

    private User $crewLead;

    protected function setUp(): void
    {
        parent::setUp();
        $this->crewLead = User::factory()->crewLead()->create();
    }

    public function test_crew_lead_can_view_passenger_list(): void
    {
        User::factory()->silver()->create(['name' => 'Alice Novak']);

        $this->actingAs($this->crewLead)
            ->get(route('admin.passengers.index'))
            ->assertOk()
            ->assertSeeText('Alice Novak');
    }

    public function test_crew_lead_can_create_passenger(): void
    {
        $this->actingAs($this->crewLead)
            ->post(route('admin.passengers.store'), [
                'name' => 'New Passenger',
                'email' => 'new@x26.ship',
                'password' => 'secret123',
                'membership_level' => 'gold',
            ])
            ->assertRedirect(route('admin.passengers.index'));

        $this->assertDatabaseHas('users', [
            'email' => 'new@x26.ship',
            'role' => 'passenger',
            'membership_level' => 'gold',
        ]);
    }

    public function test_crew_lead_can_update_passenger(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->actingAs($this->crewLead)
            ->put(route('admin.passengers.update', $passenger), [
                'name' => 'Updated Name',
                'email' => $passenger->email,
                'membership_level' => 'gold',
            ])
            ->assertRedirect(route('admin.passengers.index'));

        $this->assertDatabaseHas('users', [
            'id' => $passenger->id,
            'name' => 'Updated Name',
            'membership_level' => 'gold',
        ]);
    }

    public function test_crew_lead_can_delete_passenger(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->actingAs($this->crewLead)
            ->delete(route('admin.passengers.destroy', $passenger))
            ->assertRedirect(route('admin.passengers.index'));

        $this->assertDatabaseMissing('users', ['id' => $passenger->id]);
    }

    public function test_crew_lead_can_upgrade_membership(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->actingAs($this->crewLead)
            ->patch(route('admin.passengers.membership', $passenger), [
                'membership_level' => 'gold',
            ])
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertEquals('gold', $passenger->fresh()->membership_level);
    }

    public function test_crew_lead_can_downgrade_membership(): void
    {
        $passenger = User::factory()->gold()->create();

        $this->actingAs($this->crewLead)
            ->patch(route('admin.passengers.membership', $passenger), [
                'membership_level' => 'silver',
            ])
            ->assertSessionHas('success');

        $this->assertEquals('silver', $passenger->fresh()->membership_level);
    }

    public function test_passenger_cannot_access_admin_routes(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->actingAs($passenger)
            ->get(route('admin.passengers.index'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_admin_routes(): void
    {
        $this->get(route('admin.passengers.index'))
            ->assertRedirect(route('login'));
    }

    public function test_create_passenger_requires_valid_data(): void
    {
        $this->actingAs($this->crewLead)
            ->post(route('admin.passengers.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'password', 'membership_level']);
    }

    public function test_create_passenger_rejects_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@x26.ship']);

        $this->actingAs($this->crewLead)
            ->post(route('admin.passengers.store'), [
                'name' => 'Duplicate',
                'email' => 'taken@x26.ship',
                'password' => 'secret123',
                'membership_level' => 'silver',
            ])
            ->assertSessionHasErrors('email');
    }

    public function test_create_passenger_rejects_invalid_membership_level(): void
    {
        $this->actingAs($this->crewLead)
            ->post(route('admin.passengers.store'), [
                'name' => 'Test',
                'email' => 'test@x26.ship',
                'password' => 'secret123',
                'membership_level' => 'diamond',
            ])
            ->assertSessionHasErrors('membership_level');
    }
}
