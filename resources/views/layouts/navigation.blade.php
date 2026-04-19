<nav class="bg-white border-b border-gray-200 shadow-sm">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-16">

            <div class="flex items-center gap-10">

                <div class="flex items-center gap-2">
                    <div class="bg-green-700 text-white px-2 py-1 rounded-md font-bold">
                        CLT
                    </div>
                    <div class="text-sm leading-tight">
                        <div class="font-semibold text-gray-800">CLT Manager</div>
                        <div class="text-xs text-gray-500">Engineering Admin</div>
                    </div>
                </div>

                <!-- MENU -->
                <div class="hidden md:flex items-center gap-6 text-sm font-medium">

                    <a href="{{ route('dashboard') }}"
                       class="pb-1 {{ request()->routeIs('dashboard') ? 'text-green-700 border-b-2 border-green-700' : 'text-gray-600 hover:text-green-700' }}">
                        Dashboard
                    </a>

                    <a href="{{ route('suppliers.index') }}"
                       class="pb-1 {{ request()->is('suppliers*') ? 'text-green-700 border-b-2 border-green-700' : 'text-gray-600 hover:text-green-700' }}">
                        Suppliers
                    </a>

                    <a href="#"
                       class="pb-1 {{ request()->is('layups*') ? 'text-green-700 border-b-2 border-green-700' : 'text-gray-600 hover:text-green-700' }}">
                        Layups
                    </a>

                    <a href="#"
                       class="pb-1 text-gray-600 hover:text-green-700">
                        Layers
                    </a>

                    <a href="#"
                       class="pb-1 text-gray-600 hover:text-green-700">
                        Reports
                    </a>

                    <a href="#"
                       class="pb-1 text-gray-600 hover:text-green-700">
                        Settings
                    </a>

                </div>
            </div>

            <div class="flex items-center gap-4">

                <div class="hidden md:block">
                    <input type="text"
                           placeholder="Search layups, suppliers..."
                           class="px-4 py-2 text-sm border rounded-lg focus:outline-none focus:ring-2 focus:ring-green-600 w-64">
                </div>

                <div class="relative">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                    <span class="absolute -top-1 -right-1 bg-red-500 text-white text-xs px-1 rounded-full">1</span>
                </div>

                <!-- USER -->
            <div class="flex items-center gap-3">

                <div class="text-right text-sm hidden sm:block">
                    <div class="font-semibold text-gray-800">{{ Auth::user()->name }}</div>
                    <div class="text-xs text-gray-500">Engineering Lead</div>
                </div>

                <div class="relative" x-data="{ open: false }">

                    <button @click="open = !open"
                        class="w-9 h-9 bg-gray-200 rounded-full flex items-center justify-center font-semibold text-gray-700">
                        {{ strtoupper(substr(Auth::user()->name,0,1)) }}
                    </button>

                    <div x-show="open" @click.away="open = false"
                        class="absolute right-0 mt-2 w-40 bg-white border rounded-lg shadow-lg text-sm z-50">

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <button type="submit"
                                class="w-full text-left px-4 py-2 text-red-600 hover:bg-red-50">
                                Logout
                            </button>
                        </form>

                    </div>
                </div>

            </div>

            </div>
        </div>
    </div>
</nav>