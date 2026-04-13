<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-400 leading-tight">{{ $passenger->name }}</h2>
            <a href="{{ route('admin.passengers.edit', $passenger) }}" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-4 rounded text-sm transition">
                Edit Passenger
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-[#1a1f37] rounded-lg p-6 border border-[#2a2f47]">
                    <div class="text-gray-400 text-sm">Email</div>
                    <div class="text-white mt-1">{{ $passenger->email }}</div>
                </div>
                <div class="bg-[#1a1f37] rounded-lg p-6 border border-[#2a2f47]">
                    <div class="text-gray-400 text-sm">Membership Level</div>
                    <div class="mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-sm font-medium
                            {{ $passenger->membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                               ($passenger->membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                            {{ ucfirst($passenger->membership_level) }}
                        </span>
                    </div>
                </div>
                <div class="bg-[#1a1f37] rounded-lg p-6 border border-[#2a2f47]">
                    <div class="text-gray-400 text-sm">Total Resource Usages</div>
                    <div class="text-2xl font-bold text-amber-400 mt-1">{{ $passenger->resource_usages_count }}</div>
                </div>
            </div>

            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47]">
                <div class="px-6 py-4 border-b border-[#2a2f47]">
                    <h3 class="text-lg font-semibold text-white">Recent Activity</h3>
                </div>
                <div class="divide-y divide-[#2a2f47]">
                    @forelse($recentUsage as $usage)
                        <div class="px-6 py-3 flex justify-between items-center">
                            <span class="text-amber-400">{{ $usage->resource->name }}</span>
                            <span class="text-gray-500 text-sm">{{ $usage->used_at->format('M d, Y H:i') }}</span>
                        </div>
                    @empty
                        <div class="px-6 py-4 text-gray-500">No activity recorded.</div>
                    @endforelse
                </div>
            </div>

            <div class="mt-4">
                <a href="{{ route('admin.passengers.index') }}" class="text-gray-400 hover:text-white text-sm">&larr; Back to Passengers</a>
            </div>
        </div>
    </div>
</x-app-layout>
