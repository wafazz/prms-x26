<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-400 leading-tight">Passengers</h2>
            <a href="{{ route('admin.passengers.create') }}" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-4 rounded text-sm transition">
                + Add Passenger
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] overflow-hidden">
                <table class="min-w-full divide-y divide-[#2a2f47]">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Name</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Email</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Level</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Usages</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2f47]">
                        @forelse($passengers as $passenger)
                            <tr>
                                <td class="px-6 py-4 text-white font-medium">{{ $passenger->name }}</td>
                                <td class="px-6 py-4 text-gray-400">{{ $passenger->email }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        {{ $passenger->membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                           ($passenger->membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                        {{ ucfirst($passenger->membership_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $passenger->resource_usages_count }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.passengers.show', $passenger) }}" class="text-blue-400 hover:text-blue-300 text-sm">View</a>
                                    <a href="{{ route('admin.passengers.edit', $passenger) }}" class="text-amber-400 hover:text-amber-300 text-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.passengers.destroy', $passenger) }}" class="inline" onsubmit="return confirm('Remove this passenger?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Remove</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-8 text-center text-gray-500">No passengers yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $passengers->links() }}</div>
        </div>
    </div>
</x-app-layout>
