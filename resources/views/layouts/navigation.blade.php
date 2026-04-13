<nav x-data="{ open: false }" class="bg-[#1a1f37] border-b border-[#2a2f47] fixed top-0 left-0 right-0 z-50">
    <div class="mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="text-amber-400 font-bold text-lg">
                        X26 PRMS
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-300 hover:text-white">
                        Dashboard
                    </x-nav-link>

                    @if(auth()->user()->isPassenger())
                        <x-nav-link :href="route('resources.index')" :active="request()->routeIs('resources.index')" class="text-gray-300 hover:text-white">
                            Resources
                        </x-nav-link>
                        <x-nav-link :href="route('resources.my-usage')" :active="request()->routeIs('resources.my-usage')" class="text-gray-300 hover:text-white">
                            My Usage
                        </x-nav-link>
                    @endif

                    @if(auth()->user()->isCrewLead())
                        <x-nav-link :href="route('admin.passengers.index')" :active="request()->routeIs('admin.passengers.*')" class="text-gray-300 hover:text-white">
                            Passengers
                        </x-nav-link>
                        <x-nav-link :href="route('admin.resources.index')" :active="request()->routeIs('admin.resources.*')" class="text-gray-300 hover:text-white">
                            Resources
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')" class="text-gray-300 hover:text-white">
                            Reports
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @if(auth()->user()->isPassenger())
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium mr-3
                        {{ auth()->user()->membership_level === 'platinum' ? 'bg-purple-100 text-purple-800' :
                           (auth()->user()->membership_level === 'gold' ? 'bg-yellow-100 text-yellow-800' : 'bg-gray-100 text-gray-800') }}">
                        {{ ucfirst(auth()->user()->membership_level) }}
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-amber-100 text-amber-800 mr-3">
                        Crew Lead
                    </span>
                @endif

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-300 bg-[#1a1f37] hover:text-white focus:outline-none transition">
                            <div>{{ Auth::user()->name }}</div>
                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">Profile</x-dropdown-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                Log Out
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-300 hover:bg-gray-700 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-gray-300">
                Dashboard
            </x-responsive-nav-link>

            @if(auth()->user()->isPassenger())
                <x-responsive-nav-link :href="route('resources.index')" class="text-gray-300">Resources</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('resources.my-usage')" class="text-gray-300">My Usage</x-responsive-nav-link>
            @endif

            @if(auth()->user()->isCrewLead())
                <x-responsive-nav-link :href="route('admin.passengers.index')" class="text-gray-300">Passengers</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.resources.index')" class="text-gray-300">Resources</x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" class="text-gray-300">Reports</x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-gray-200">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-gray-400">{{ Auth::user()->email }}</div>
            </div>
            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')" class="text-gray-300">Profile</x-responsive-nav-link>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();" class="text-gray-300">
                        Log Out
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
