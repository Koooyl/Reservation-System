<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.10/main.min.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="//unpkg.com/alpinejs" defer></script>

    <script>
document.addEventListener('DOMContentLoaded', function() {
  var calendarEl = document.getElementById('calendar');

  var calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'dayGridMonth',
    events: @json($events),
    height: 650,
    eventColor: '#2563eb', // blue
  });

  calendar.render();
});
</script>
</head>

<body class="font-sans antialiased bg-gray-100">

<div class="flex min-h-screen">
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

       <p class="text-xs uppercase text-gray-500 mt-4 mb-1">Reservations</p>

<a href="{{ route('reservations.car.create', 1) }}"
   class="block px-3 py-2 rounded {{ request()->routeIs('reservations.car.*') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-blue-50 text-gray-700' }}">
    Car Service
</a>

<a href="{{ route('reservations.lrm.create', 1) }}"
   class="block px-3 py-2 rounded {{ request()->routeIs('reservations.lrm.*') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-blue-50 text-gray-700' }}">
    LRMDS Rooms
</a>

<a href="{{ route('reservations.hall.create', 1) }}"
   class="block px-3 py-2 rounded {{ request()->routeIs('reservations.hall.*') ? 'bg-blue-100 text-blue-700 font-medium' : 'hover:bg-blue-50 text-gray-700' }}">
    Conference Hall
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

    

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1">

        @if (isset($header))
            <header class="bg-white border-b shadow-sm">
                <div class="max-w-7xl mx-auto py-4 px-6">
                    {{ $header }}
                </div>
            </header>
        @endif

        <main class="p-6">
            @yield('content')
        </main>

    </div>

</div>

</body>
</html>
