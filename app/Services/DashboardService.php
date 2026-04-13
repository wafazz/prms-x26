<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\ResourceUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    public function getCrewLeadData(): array
    {
        $totalPassengers = User::where('role', 'passenger')->count();
        $totalResources = Resource::count();
        $totalUsages = ResourceUsage::count();

        return [
            'totalPassengers' => $totalPassengers,
            'silverCount' => User::where('role', 'passenger')->where('membership_level', 'silver')->count(),
            'goldCount' => User::where('role', 'passenger')->where('membership_level', 'gold')->count(),
            'platinumCount' => User::where('role', 'passenger')->where('membership_level', 'platinum')->count(),
            'totalResources' => $totalResources,
            'totalUsages' => $totalUsages,
            'usageTrend' => $this->getUsageTrend(),
            'topResources' => $this->getTopResources(),
            'usageByTier' => $this->getUsageByTier(),
            'dailyActive' => $this->getDailyActive(),
            'utilizationRate' => $this->getUtilizationRate($totalResources, $totalPassengers),
            'todayUsages' => ResourceUsage::whereDate('used_at', now()->toDateString())->count(),
            'recentActivity' => $this->getRecentActivity(),
            'resourcesByCategory' => $this->getResourcesByCategory(),
            'resourceDonut' => $this->getResourceDonut(),
            'hourlyData' => $this->getHourlyData(),
        ];
    }

    public function getPassengerData(User $user): array
    {
        return [
            'accessibleResources' => Resource::all()->filter(fn ($r) => $user->canAccess($r)),
            'recentUsage' => $user->resourceUsages()->with('resource')->latest('used_at')->limit(5)->get(),
            'totalResources' => Resource::count(),
            'usageCount' => $user->resourceUsages()->count(),
            'myResourceUsage' => $user->resourceUsages()
                ->select('resource_id', DB::raw('COUNT(*) as count'))
                ->groupBy('resource_id')
                ->with('resource')
                ->get(),
        ];
    }

    private function getUsageTrend(): array
    {
        $trend = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $trend[] = [
                'label' => $date->format('M d'),
                'count' => ResourceUsage::whereDate('used_at', $date->toDateString())->count(),
            ];
        }
        return $trend;
    }

    private function getTopResources()
    {
        return Resource::withCount('usages')
            ->orderByDesc('usages_count')
            ->get();
    }

    private function getUsageByTier()
    {
        return ResourceUsage::join('users', 'resource_usages.user_id', '=', 'users.id')
            ->select('users.membership_level', DB::raw('COUNT(*) as total'))
            ->groupBy('users.membership_level')
            ->pluck('total', 'membership_level');
    }

    private function getDailyActive(): array
    {
        $daily = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $daily[] = [
                'label' => $date->format('M d'),
                'count' => ResourceUsage::whereDate('used_at', $date->toDateString())
                    ->distinct('user_id')
                    ->count('user_id'),
            ];
        }
        return $daily;
    }

    private function getUtilizationRate(int $totalResources, int $totalPassengers): float
    {
        $todayUsages = ResourceUsage::whereDate('used_at', now()->toDateString())->count();
        $denominator = $totalResources * $totalPassengers ?: 1;
        return min(round(($todayUsages / $denominator) * 100, 1), 100);
    }

    private function getRecentActivity()
    {
        return ResourceUsage::with(['user', 'resource'])
            ->latest('used_at')
            ->limit(10)
            ->get();
    }

    private function getResourcesByCategory()
    {
        return Resource::withCount('usages')
            ->get()
            ->groupBy('minimum_membership_level')
            ->map(fn ($group) => $group->sum('usages_count'));
    }

    private function getResourceDonut()
    {
        return $this->getTopResources()->map(fn ($r) => [
            'name' => $r->name,
            'count' => $r->usages_count,
            'level' => $r->minimum_membership_level,
        ]);
    }

    private function getHourlyData(): array
    {
        $hourlyUsage = ResourceUsage::selectRaw("CAST(strftime('%H', used_at) AS INTEGER) as hour, COUNT(*) as count")
            ->groupBy('hour')
            ->pluck('count', 'hour')
            ->toArray();

        $data = [];
        for ($h = 0; $h < 24; $h++) {
            $data[] = $hourlyUsage[$h] ?? 0;
        }
        return $data;
    }
}
