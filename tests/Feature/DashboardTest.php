<?php

namespace Tests\Feature;

use App\Models\Resource;
use App\Models\ResourceUsage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_crew_lead_sees_admin_dashboard(): void
    {
        $crewLead = User::factory()->crewLead()->create();
        User::factory()->silver()->count(3)->create();

        $this->actingAs($crewLead)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('totalPassengers', 3);
    }

    public function test_passenger_sees_passenger_dashboard(): void
    {
        $passenger = User::factory()->silver()->create();
        Resource::factory()->silver()->create();

        $this->actingAs($passenger)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertViewHas('accessibleResources');
    }

    public function test_passenger_dashboard_shows_accessible_resources(): void
    {
        $passenger = User::factory()->gold()->create();
        $silverResource = Resource::factory()->silver()->create();
        $goldResource = Resource::factory()->gold()->create();
        $platinumResource = Resource::factory()->platinum()->create();

        $response = $this->actingAs($passenger)->get(route('dashboard'));

        $accessible = $response->viewData('accessibleResources');
        $this->assertTrue($accessible->contains($silverResource));
        $this->assertTrue($accessible->contains($goldResource));
        $this->assertFalse($accessible->contains($platinumResource));
    }

    public function test_guest_cannot_access_dashboard(): void
    {
        $this->get(route('dashboard'))
            ->assertRedirect(route('login'));
    }

    public function test_crew_lead_dashboard_has_chart_data(): void
    {
        $crewLead = User::factory()->crewLead()->create();

        $this->actingAs($crewLead)
            ->get(route('dashboard'))
            ->assertViewHas('usageTrend')
            ->assertViewHas('hourlyData')
            ->assertViewHas('utilizationRate');
    }
}
