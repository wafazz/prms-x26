<x-guest-layout>
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-gray-300">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="block mt-1 w-full bg-gray-700 border-gray-600 text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
            @error('email') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="mt-4">
            <label for="password" class="block text-sm font-medium text-gray-300">Password</label>
            <input id="password" type="password" name="password" required
                   class="block mt-1 w-full bg-gray-700 border-gray-600 text-white rounded-lg focus:ring-amber-500 focus:border-amber-500">
            @error('password') <p class="text-red-400 text-sm mt-1">{{ $message }}</p> @enderror
        </div>

        <div class="block mt-4">
            <label for="remember_me" class="inline-flex items-center">
                <input id="remember_me" type="checkbox" class="rounded bg-gray-700 border-gray-600 text-amber-500 focus:ring-amber-500" name="remember">
                <span class="ms-2 text-sm text-gray-400">Remember me</span>
            </label>
        </div>

        <div class="flex items-center justify-end mt-4">
            <button type="submit" class="bg-amber-500 hover:bg-amber-600 text-gray-900 font-semibold py-2 px-6 rounded transition">
                Log In
            </button>
        </div>
    </form>
</x-guest-layout>
