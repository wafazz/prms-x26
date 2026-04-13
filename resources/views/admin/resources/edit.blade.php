<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Edit Resource — {{ $resource->name }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-[#1a1f37] rounded-lg border border-[#2a2f47] p-6">
                <form method="POST" action="{{ route('admin.resources.update', $resource) }}">
                    @csrf
                    @method('PUT')

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Resource Name</label>
                        <input type="text" name="name" value="{{ old('name', $resource->name) }}" required
                               class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                        @error('name') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
                    </div>

                    <div class="mb-4">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Description</label>
                        <textarea name="description" rows="3"
                                  class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">{{ old('description', $resource->description) }}</textarea>
                    </div>

                    <div class="mb-6">
                        <label class="block text-gray-300 text-sm font-medium mb-1">Minimum Membership Level</label>
                        <select name="minimum_membership_level" required
                                class="w-full bg-[#2a2f47] border-[#3a3f57] text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
                            <option value="silver" {{ old('minimum_membership_level', $resource->minimum_membership_level) === 'silver' ? 'selected' : '' }}>Silver</option>
                            <option value="gold" {{ old('minimum_membership_level', $resource->minimum_membership_level) === 'gold' ? 'selected' : '' }}>Gold</option>
                            <option value="platinum" {{ old('minimum_membership_level', $resource->minimum_membership_level) === 'platinum' ? 'selected' : '' }}>Platinum</option>
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3">
                        <a href="{{ route('admin.resources.index') }}" class="px-4 py-2 text-gray-400 hover:text-white transition">Cancel</a>
                        <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-6 rounded transition">
                            Update Resource
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
