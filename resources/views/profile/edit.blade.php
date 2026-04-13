<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-amber-400 leading-tight">Profile</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Profile Overview + Photo Upload --}}
            <div class="bg-[#1a1f37] rounded-xl border border-[#2a2f47] p-6 mb-6">
                <div class="flex flex-col sm:flex-row items-center sm:items-start gap-6">
                    {{-- Photo Section --}}
                    <div class="flex flex-col items-center" x-data="{ preview: null }">
                        <div class="relative group">
                            @if($user->profile_photo)
                                <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                     alt="{{ $user->name }}"
                                     class="w-24 h-24 rounded-full object-cover border-2 border-[#2a2f47]"
                                     x-show="!preview">
                                <img :src="preview"
                                     x-show="preview"
                                     class="w-24 h-24 rounded-full object-cover border-2 border-amber-500">
                            @else
                                <div x-show="!preview"
                                     class="w-24 h-24 rounded-full flex items-center justify-center text-3xl font-bold border-2 border-[#2a2f47]
                                    {{ auth()->user()->isCrewLead() ? 'bg-amber-500/20 text-amber-400' :
                                       (auth()->user()->membership_level === 'platinum' ? 'bg-purple-500/20 text-purple-400' :
                                       (auth()->user()->membership_level === 'gold' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-gray-500/20 text-gray-400')) }}">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <img :src="preview"
                                     x-show="preview"
                                     class="w-24 h-24 rounded-full object-cover border-2 border-amber-500">
                            @endif

                            {{-- Hover overlay --}}
                            <label for="photo-input"
                                   class="absolute inset-0 w-24 h-24 rounded-full bg-black/50 flex items-center justify-center cursor-pointer opacity-0 group-hover:opacity-100 transition">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </label>
                        </div>

                        {{-- Upload form --}}
                        <form method="POST" action="{{ route('profile.photo') }}" enctype="multipart/form-data" id="photo-form">
                            @csrf
                            <input type="file" name="photo" id="photo-input" accept="image/*" class="hidden"
                                   @change="preview = URL.createObjectURL($event.target.files[0]); $nextTick(() => document.getElementById('photo-form').submit())">
                        </form>

                        @if($user->profile_photo)
                            <form method="POST" action="{{ route('profile.photo.delete') }}" class="mt-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-400 hover:text-red-300 text-xs transition">Remove photo</button>
                            </form>
                        @else
                            <label for="photo-input" class="text-amber-400 hover:text-amber-300 text-xs mt-2 cursor-pointer transition">Upload photo</label>
                        @endif

                        @error('photo')
                            <p class="text-red-400 text-xs mt-1">{{ $message }}</p>
                        @enderror

                        @if(session('status') === 'photo-updated')
                            <p x-data="{ show: true }" x-show="show" x-transition
                               x-init="setTimeout(() => show = false, 2000)"
                               class="text-green-400 text-xs mt-1">Photo updated.</p>
                        @endif
                        @if(session('status') === 'photo-removed')
                            <p x-data="{ show: true }" x-show="show" x-transition
                               x-init="setTimeout(() => show = false, 2000)"
                               class="text-green-400 text-xs mt-1">Photo removed.</p>
                        @endif
                    </div>

                    {{-- Info --}}
                    <div class="text-center sm:text-left">
                        <h3 class="text-xl font-bold text-white">{{ $user->name }}</h3>
                        <p class="text-gray-400 text-sm">{{ $user->email }}</p>
                        <div class="mt-2">
                            @if(auth()->user()->isCrewLead())
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-500/20 text-amber-400">
                                    Crew Lead
                                </span>
                            @else
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ auth()->user()->membership_level === 'platinum' ? 'bg-purple-500/20 text-purple-400' :
                                       (auth()->user()->membership_level === 'gold' ? 'bg-yellow-500/20 text-yellow-400' : 'bg-gray-500/20 text-gray-400') }}">
                                    {{ ucfirst(auth()->user()->membership_level) }} Passenger
                                </span>
                            @endif
                        </div>
                        <p class="text-gray-500 text-xs mt-2">Member since {{ $user->created_at->format('M d, Y') }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Update Profile Information --}}
                <div class="bg-[#1a1f37] rounded-xl border border-[#2a2f47] p-6">
                    <h3 class="text-white font-semibold text-lg mb-1">Profile Information</h3>
                    <p class="text-gray-500 text-sm mb-6">Update your name and email address.</p>

                    <form method="post" action="{{ route('profile.update') }}">
                        @csrf
                        @method('patch')

                        <div class="mb-4">
                            <x-input-label for="name" value="Name" />
                            <x-text-input id="name" name="name" type="text" class="mt-1 block w-full" :value="old('name', $user->name)" required autofocus />
                            <x-input-error class="mt-2" :messages="$errors->get('name')" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="email" value="Email" />
                            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required />
                            <x-input-error class="mt-2" :messages="$errors->get('email')" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Save Changes</x-primary-button>

                            @if (session('status') === 'profile-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition
                                   x-init="setTimeout(() => show = false, 2000)"
                                   class="text-sm text-green-400">Saved.</p>
                            @endif
                        </div>
                    </form>
                </div>

                {{-- Update Password --}}
                <div class="bg-[#1a1f37] rounded-xl border border-[#2a2f47] p-6">
                    <h3 class="text-white font-semibold text-lg mb-1">Update Password</h3>
                    <p class="text-gray-500 text-sm mb-6">Use a strong password to keep your account secure.</p>

                    <form method="post" action="{{ route('password.update') }}">
                        @csrf
                        @method('put')

                        <div class="mb-4">
                            <x-input-label for="update_password_current_password" value="Current Password" />
                            <x-text-input id="update_password_current_password" name="current_password" type="password" class="mt-1 block w-full" autocomplete="current-password" />
                            <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-2" />
                        </div>

                        <div class="mb-4">
                            <x-input-label for="update_password_password" value="New Password" />
                            <x-text-input id="update_password_password" name="password" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <x-input-label for="update_password_password_confirmation" value="Confirm Password" />
                            <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" autocomplete="new-password" />
                            <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-2" />
                        </div>

                        <div class="flex items-center gap-4">
                            <x-primary-button>Update Password</x-primary-button>

                            @if (session('status') === 'password-updated')
                                <p x-data="{ show: true }" x-show="show" x-transition
                                   x-init="setTimeout(() => show = false, 2000)"
                                   class="text-sm text-green-400">Updated.</p>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
