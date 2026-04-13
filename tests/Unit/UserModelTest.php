<?php

namespace Tests\Unit;

use App\Models\Resource;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    use RefreshDatabase;

    public function test_crew_lead_is_identified_correctly(): void
    {
        $crewLead = User::factory()->crewLead()->create();

        $this->assertTrue($crewLead->isCrewLead());
        $this->assertFalse($crewLead->isPassenger());
    }

    public function test_passenger_is_identified_correctly(): void
    {
        $passenger = User::factory()->silver()->create();

        $this->assertTrue($passenger->isPassenger());
        $this->assertFalse($passenger->isCrewLead());
    }

    public function test_silver_can_access_silver_resource(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->silver()->create();

        $this->assertTrue($user->canAccess($resource));
    }

    public function test_silver_cannot_access_gold_resource(): void
    {
        $user = User::factory()->silver()->create();
        $resource = Resource::factory()->gold()->create();

        $this->assertFalse($user->canAccess($resource));
    }

    public function test_gold_inherits_silver_access(): void
    {
        $user = User::factory()->gold()->create();
        $silverResource = Resource::factory()->silver()->create();
        $goldResource = Resource::factory()->gold()->create();

        $this->assertTrue($user->canAccess($silverResource));
        $this->assertTrue($user->canAccess($goldResource));
    }

    public function test_platinum_can_access_all_tiers(): void
    {
        $user = User::factory()->platinum()->create();

        $this->assertTrue($user->canAccess(Resource::factory()->silver()->create()));
        $this->assertTrue($user->canAccess(Resource::factory()->gold()->create()));
        $this->assertTrue($user->canAccess(Resource::factory()->platinum()->create()));
    }

    public function test_crew_lead_limit_check(): void
    {
        $this->assertFalse(User::crewLeadLimitReached());

        User::factory()->crewLead()->count(3)->create();

        $this->assertTrue(User::crewLeadLimitReached());
    }

    public function test_hierarchy_constant_has_correct_order(): void
    {
        $this->assertGreaterThan(User::HIERARCHY['gold'], User::HIERARCHY['platinum']);
        $this->assertGreaterThan(User::HIERARCHY['silver'], User::HIERARCHY['gold']);
    }
}
