<!-- SIDEBAR -->
<aside class="w-64 bg-white border-r shadow-sm flex flex-col min-h-screen">
    
    <!-- HEADER / LOGO -->
    <div class="p-4 border-b flex items-center justify-between">
        <span class="text-lg font-semibold text-gray-800">{{ config('app.name', 'Laravel') }}</span>
    </div>

    <!-- NAV MENU -->
    <nav class="flex-1 px-4 py-6 space-y-1 text-gray-700">

        <!-- Dashboard -->
        <a href="{{ route('dashboard') }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md transition
           {{ request()->routeIs('dashboard') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-gray-100' }}">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                 viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                <path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a2 2 0 002 2h3m10-12l-2-2m2 2v10a2 2 0 01-2 2h-3m-4 0v-6h6v6"/>
            </svg>
            Dashboard
        </a>

        <!-- Section Label -->
        <p class="text-xs uppercase text-gray-400 font-semibold mt-6 mb-2">Reservations</p>

        <!-- Car -->
        <a href="{{ route('reservations.create', ['category' => 'car']) }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md transition
           {{ request()->is('reservations/create/car') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-gray-100' }}">
            🚗 Car Service
        </a>

        <!-- LRM Rooms -->
        <a href="{{ route('reservations.create', ['category' => 'lrm']) }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md transition
           {{ request()->is('reservations/create/lrm') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-gray-100' }}">
            🏛️ LRMDS Rooms
        </a>

        <!-- Conference Hall -->
        <a href="{{ route('reservations.create', ['category' => 'conference']) }}"
           class="flex items-center gap-3 px-3 py-2 rounded-md transition
           {{ request()->is('reservations/create/conference') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-gray-100' }}">
            🎤 Conference Hall
        </a>

    </nav>

    <!-- FOOTER / LOGOUT -->
    <div class="border-t p-4">
        @auth
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button class="w-full flex items-center gap-3 px-3 py-2 rounded-md hover:bg-red-50 text-red-600 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                         viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
                         <path d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1m0-10v1m0 4"/>
                    </svg>
                    Logout
                </button>
            </form>
        @endauth

        @guest
            <a href="{{ route('login') }}"
               class="block px-3 py-2 rounded-md hover:bg-gray-100 transition">
                Login
            </a>
        @endguest
    </div>

</aside>
<!-- END SIDEBAR -->
