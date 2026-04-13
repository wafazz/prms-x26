<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-amber-400 leading-tight">Ship Resources</h2>
            <a href="{{ route('admin.resources.create') }}" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-4 rounded text-sm transition">
                + Provision Resource
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] overflow-hidden">
                <table class="min-w-full divide-y divide-[#2a2f47]">
                    <thead>
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Resource</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Description</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Min. Level</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-400 uppercase tracking-wider">Usages</th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-400 uppercase tracking-wider">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#2a2f47]">
                        @foreach($resources as $resource)
                            <tr>
                                <td class="px-6 py-4 text-white font-medium">{{ $resource->name }}</td>
                                <td class="px-6 py-4 text-gray-400 text-sm">{{ $resource->description }}</td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        {{ $resource->minimum_membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                           ($resource->minimum_membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                        {{ ucfirst($resource->minimum_membership_level) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-gray-400">{{ $resource->usages_count }}</td>
                                <td class="px-6 py-4 text-right space-x-2">
                                    <a href="{{ route('admin.resources.edit', $resource) }}" class="text-amber-400 hover:text-amber-300 text-sm">Edit</a>
                                    <form method="POST" action="{{ route('admin.resources.destroy', $resource) }}" class="inline" onsubmit="return confirm('Decommission this resource?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-400 hover:text-red-300 text-sm">Decommission</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
