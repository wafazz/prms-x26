<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Edit Passenger — {{ $passenger->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            {{-- Edit Details --}}
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] p-6 mb-6">
                <h3 class="text-white font-semibold mb-4">Passenger Details</h3>
                <form method="POST" action="{{ route('admin.passengers.update', $passenger) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name', $passenger->name) }}" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email', $passenger->email) }}" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Membership Level</label>
                        <select name="membership_level" required
                                class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <option value="silver" {{ old('membership_level', $passenger->membership_level) === 'silver' ? 'selected' : '' }}>Silver</option>
                            <option value="gold" {{ old('membership_level', $passenger->membership_level) === 'gold' ? 'selected' : '' }}>Gold</option>
                            <option value="platinum" {{ old('membership_level', $passenger->membership_level) === 'platinum' ? 'selected' : '' }}>Platinum</option>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.passengers.index') }}" class="px-4 py-2 text-gray-400 hover:text-white transition">Cancel</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-6 rounded transition">
                            Update Passenger
                        </button>
                    </div>
                </form>
            </div>

            {{-- Quick Tier Change --}}
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] p-6">
                <h3 class="text-white font-semibold mb-4">Quick Tier Change</h3>
                <div class="flex space-x-3">
                    @foreach(['silver', 'gold', 'platinum'] as $level)
                        <form method="POST" action="{{ route('admin.passengers.membership', $passenger) }}">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="membership_level" value="{{ $level }}">
                            <button type="submit"
                                {{ $passenger->membership_level === $level ? 'disabled' : '' }}
                                class="px-4 py-2 rounded font-medium text-sm transition
                                    {{ $passenger->membership_level === $level
                                        ? 'bg-gray-600 text-gray-400 cursor-not-allowed'
                                        : ($level === 'platinum' ? 'bg-purple-600 hover:bg-purple-700 text-white' :
                                           ($level === 'gold' ? 'bg-yellow-600 hover:bg-yellow-700 text-white' : 'bg-gray-600 hover:bg-gray-500 text-white')) }}">
                                {{ ucfirst($level) }}
                                @if($passenger->membership_level === $level) (Current) @endif
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
