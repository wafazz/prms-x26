<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Ship Resources</h2>
    </x-slot>

    <div class="py-8">
        <div class="mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($resources as $resource)
                    @php $canAccess = $user->canAccess($resource); @endphp
                    <div class="bg-[#1a1f37] rounded-lg border {{ $canAccess ? 'border-[#2a2f47]' : 'border-gray-800 opacity-50' }} p-6">
                        <div class="flex items-start justify-between mb-3">
                            <h3 class="text-lg font-semibold {{ $canAccess ? 'text-white' : 'text-gray-500' }}">
                                {{ $resource->name }}
                            </h3>
                            <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                {{ $resource->minimum_membership_level === 'platinum' ? 'bg-purple-900 text-purple-300' :
                                   ($resource->minimum_membership_level === 'gold' ? 'bg-yellow-900 text-yellow-300' : 'bg-[#2a2f47] text-gray-300') }}">
                                {{ ucfirst($resource->minimum_membership_level) }}
                            </span>
                        </div>
                        <p class="text-gray-400 text-sm mb-4">{{ $resource->description }}</p>

                        @if($canAccess)
                            <form method="POST" action="{{ route('resources.use', $resource) }}">
                                @csrf
                                <button type="submit" class="w-full bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-4 rounded transition">
                                    Use Resource
                                </button>
                            </form>
                        @else
                            <div class="w-full bg-[#2a2f47] text-gray-500 font-semibold py-2 px-4 rounded text-center">
                                Requires {{ ucfirst($resource->minimum_membership_level) }}
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</x-app-layout>
