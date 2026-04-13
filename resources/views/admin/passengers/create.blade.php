<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Add New Passenger</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] p-6">
                <form method="POST" action="{{ route('admin.passengers.store') }}">
                    @csrf

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Password</label>
                        <input type="password" name="password" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('password') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Membership Level</label>
                        <select name="membership_level" required
                                class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <option value="silver" {{ old('membership_level') === 'silver' ? 'selected' : '' }}>Silver</option>
                            <option value="gold" {{ old('membership_level') === 'gold' ? 'selected' : '' }}>Gold</option>
                            <option value="platinum" {{ old('membership_level') === 'platinum' ? 'selected' : '' }}>Platinum</option>
                        </select>
                        @error('membership_level') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.passengers.index') }}" class="px-4 py-2 text-gray-400 hover:text-white transition">Cancel</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-6 rounded transition">
                            Create Passenger
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
