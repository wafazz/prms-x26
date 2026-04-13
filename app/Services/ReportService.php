<?php

namespace App\Services;

use App\Models\Resource;
use App\Models\ResourceUsage;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class ReportService
{
    public function getReportData(): array
    {
        return [
            'usageByLevel' => $this->getUsageByLevel(),
            'topResources' => Resource::withCount('usages')->orderByDesc('usages_count')->get(),
            'passengersByLevel' => $this->getPassengersByLevel(),
            'recentActivity' => ResourceUsage::with(['user', 'resource'])->latest('used_at')->limit(20)->get(),
            'totalUsages' => ResourceUsage::count(),
        ];
    }

    private function getUsageByLevel()
    {
        return ResourceUsage::join('users', 'resource_usages.user_id', '=', 'users.id')
            ->select('users.membership_level', DB::raw('COUNT(*) as total_uses'))
            ->groupBy('users.membership_level')
            ->pluck('total_uses', 'membership_level');
    }

    private function getPassengersByLevel()
    {
        return User::where('role', 'passenger')
            ->select('membership_level', DB::raw('COUNT(*) as count'))
            ->groupBy('membership_level')
            ->pluck('count', 'membership_level');
    }
}
