<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Reports & Analytics</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Summary Cards --}}
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
                <div class="bg-[#1a1f37] rounded-lg p-6 border border-[#2a2f47]">
                    <div class="text-gray-400 text-sm">Total Usages</div>
                    <div class="text-3xl font-bold text-white mt-1">{{ $totalUsages }}</div>
                </div>
                @foreach(['silver', 'gold', 'platinum'] as $level)
                    <div class="bg-[#1a1f37] rounded-lg p-6 border border-[#2a2f47]">
                        <div class="text-gray-400 text-sm">{{ ucfirst($level) }} Passengers</div>
                        <div class="text-2xl font-bold mt-1
                            {{ $level === 'platinum' ? 'text-purple-400' : ($level === 'gold' ? 'text-yellow-400' : 'text-gray-300') }}">
                            {{ $passengersByLevel[$level] ?? 0 }}
                        </div>
                        <div class="text-sm text-gray-500 mt-1">{{ $usageByLevel[$level] ?? 0 }} usages</div>
                    </div>
                @endforeach
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                {{-- Resource Usage Ranking --}}
                <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47]">
                    <div class="px-6 py-4 border-b border-[#2a2f47]">
                        <h3 class="text-lg font-semibold text-white">Resource Usage Ranking</h3>
                        <p class="text-gray-400 text-sm">Identifies high-demand resources</p>
                    </div>
                    <div class="p-6">
                        @php $maxUsage = $topResources->max('usages_count') ?: 1; @endphp
                        @foreach($topResources as $resource)
                            <div class="mb-4 last:mb-0">
                                <div class="flex justify-between items-center mb-1">
                                    <div class="flex items-center">
                                        <span class="text-white text-sm">{{ $resource->name }}</span>
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium ml-2
                                            {{ $resource->minimum_membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                               ($resource->minimum_membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                            {{ ucfirst($resource->minimum_membership_level) }}
                                        </span>
                                    </div>
                                    <span class="text-amber-400 text-sm font-medium">{{ $resource->usages_count }}</span>
                                </div>
                                <div class="w-full bg-[#2a2f47] rounded-full h-2">
                                    <div class="bg-amber-500 h-2 rounded-full transition-all" style="width: {{ ($resource->usages_count / $maxUsage) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Usage by Membership Level --}}
                <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47]">
                    <div class="px-6 py-4 border-b border-[#2a2f47]">
                        <h3 class="text-lg font-semibold text-white">Usage Distribution by Level</h3>
                        <p class="text-gray-400 text-sm">Ship-wide resource distribution</p>
                    </div>
                    <div class="p-6">
                        @php $maxLevelUsage = max($usageByLevel->max() ?: 1, 1); @endphp
                        @foreach(['silver', 'gold', 'platinum'] as $level)
                            @php $count = $usageByLevel[$level] ?? 0; @endphp
                            <div class="mb-6 last:mb-0">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="text-sm font-medium
                                        {{ $level === 'platinum' ? 'text-purple-400' : ($level === 'gold' ? 'text-yellow-400' : 'text-gray-300') }}">
                                        {{ ucfirst($level) }}
                                    </span>
                                    <span class="text-gray-400 text-sm">{{ $count }} usages ({{ $passengersByLevel[$level] ?? 0 }} passengers)</span>
                                </div>
                                <div class="w-full bg-[#2a2f47] rounded-full h-3">
                                    <div class="h-3 rounded-full transition-all
                                        {{ $level === 'platinum' ? 'bg-purple-500' : ($level === 'gold' ? 'bg-yellow-500' : 'bg-gray-500') }}"
                                        style="width: {{ ($count / $maxLevelUsage) * 100 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            {{-- Recent Activity Log --}}
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] mt-8">
                <div class="px-6 py-4 border-b border-[#2a2f47]">
                    <h3 class="text-lg font-semibold text-white">Activity Log</h3>
                </div>
                <div class="overflow-hidden">
                    <table class="min-w-full divide-y divide-[#2a2f47]">
                        <thead>
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Passenger</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Level</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Resource</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Time</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#2a2f47]">
                            @foreach($recentActivity as $activity)
                                <tr>
                                    <td class="px-6 py-3 text-white">{{ $activity->user->name }}</td>
                                    <td class="px-6 py-3">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                            {{ $activity->user->membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                               ($activity->user->membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                            {{ ucfirst($activity->user->membership_level) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3 text-amber-400">{{ $activity->resource->name }}</td>
                                    <td class="px-6 py-3 text-gray-400 text-sm">{{ $activity->used_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
