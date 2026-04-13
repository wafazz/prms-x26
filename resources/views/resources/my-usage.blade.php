<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">My Usage History</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] overflow-hidden">
                <table class="min-w-full divide-y divide-[#2a2f47]">
                    <thead class="bg-gray-750">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Resource</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Level Required</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Used At</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2f47]">
                        @forelse($usages as $usage)
                            <tr>
                                <td class="px-6 py-4 text-white">{{ $usage->resource->name }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        {{ $usage->resource->minimum_membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                           ($usage->resource->minimum_membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                        {{ ucfirst($usage->resource->minimum_membership_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $usage->used_at->format('M d, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-6 py-8 text-center text-gray-500">No usage history yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $usages->links() }}</div>
        </div>
    </div>
</x-app-layout>
