<?php

namespace Database\Seeders;

use App\Models\Resource;
use App\Models\ResourceUsage;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 3 Crew Leads (max allowed)
        $crewLeads = [
            ['name' => 'Commander Reyes', 'email' => 'reyes@x26.ship'],
            ['name' => 'Lt. Chen', 'email' => 'chen@x26.ship'],
            ['name' => 'Officer Park', 'email' => 'park@x26.ship'],
        ];

        foreach ($crewLeads as $cl) {
            User::create([
                'name' => $cl['name'],
                'email' => $cl['email'],
                'password' => Hash::make('password'),
                'role' => 'crew_lead',
                'membership_level' => null,
            ]);
        }

        // Passengers (mix of tiers)
        $passengers = [
            ['name' => 'Alice Novak', 'email' => 'alice@x26.ship', 'membership_level' => 'silver'],
            ['name' => 'Bob Torres', 'email' => 'bob@x26.ship', 'membership_level' => 'silver'],
            ['name' => 'Clara Osei', 'email' => 'clara@x26.ship', 'membership_level' => 'gold'],
            ['name' => 'David Kim', 'email' => 'david@x26.ship', 'membership_level' => 'gold'],
            ['name' => 'Eva Marsh', 'email' => 'eva@x26.ship', 'membership_level' => 'platinum'],
            ['name' => 'Faris Rahman', 'email' => 'faris@x26.ship', 'membership_level' => 'platinum'],
        ];

        $passengerModels = [];
        foreach ($passengers as $p) {
            $passengerModels[] = User::create([
                'name' => $p['name'],
                'email' => $p['email'],
                'password' => Hash::make('password'),
                'role' => 'passenger',
                'membership_level' => $p['membership_level'],
            ]);
        }

        // Resources
        $resources = [
            ['name' => 'Food Stations', 'description' => 'Standard nutrition dispensers for all passengers', 'minimum_membership_level' => 'silver'],
            ['name' => 'Sleeping Pods', 'description' => 'Shared rest chambers with basic amenities', 'minimum_membership_level' => 'silver'],
            ['name' => 'Basic Hygiene', 'description' => 'Communal sanitation and hygiene facilities', 'minimum_membership_level' => 'silver'],
            ['name' => 'Private Cabins', 'description' => 'Individual living quarters with enhanced privacy', 'minimum_membership_level' => 'gold'],
            ['name' => 'Adv. Medical Bay', 'description' => 'Full diagnostic and treatment suite with AI-assisted care', 'minimum_membership_level' => 'gold'],
            ['name' => 'Luxury O2 Pods', 'description' => 'Premium oxygen therapy chambers with aromatherapy', 'minimum_membership_level' => 'platinum'],
            ['name' => 'VIP Rec Deck', 'description' => 'Exclusive recreation area with zero-gravity lounge', 'minimum_membership_level' => 'platinum'],
        ];

        $resourceModels = [];
        foreach ($resources as $r) {
            $resourceModels[] = Resource::create($r);
        }

        // Seed usage history for demo (past 30 days)
        $hierarchy = User::HIERARCHY;
        foreach ($passengerModels as $passenger) {
            $usageCount = rand(5, 15);
            for ($i = 0; $i < $usageCount; $i++) {
                // Pick a random resource the passenger can access
                $accessibleResources = array_filter($resourceModels, function ($r) use ($passenger, $hierarchy) {
                    return ($hierarchy[$passenger->membership_level] ?? 0) >= ($hierarchy[$r->minimum_membership_level] ?? 0);
                });

                if (empty($accessibleResources)) continue;

                $resource = $accessibleResources[array_rand($accessibleResources)];

                ResourceUsage::create([
                    'user_id' => $passenger->id,
                    'resource_id' => $resource->id,
                    'used_at' => now()->subDays(rand(0, 30))->subHours(rand(0, 23))->subMinutes(rand(0, 59)),
                ]);
            }
        }
    }
}
