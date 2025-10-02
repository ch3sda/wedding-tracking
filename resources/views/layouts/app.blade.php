<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <title>Wedding Tracker</title>
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-gray-100 flex h-screen" x-data="{ open: false }">

    <!-- Sidebar -->
    <div 
        class="fixed inset-y-0 left-0 w-64 bg-blue-700 text-white flex-shrink-0 flex flex-col transform transition-transform duration-300 z-40"
        :class="open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'">
        <div class="text-2xl font-bold p-6 flex items-center justify-between">
            𝒱𝒾𝓁𝒾𝓂˚ʚ♡ɞ˚𝒩𝒾𝓉𝒶
            <!-- Close button (mobile only) -->
            <button class="md:hidden" @click="open = false">
                ✕
            </button>
        </div>
        <nav class="flex-1 px-2 space-y-2">
            <a href="{{ route('dashboard') }}" class="block py-2 px-4 rounded hover:bg-blue-600 {{ request()->routeIs('dashboard') ? 'bg-blue-800' : '' }}">Dashboard</a>
            <a href="{{ route('guests.index') }}" class="block py-2 px-4 rounded hover:bg-blue-600 {{ request()->routeIs('guests.*') ? 'bg-blue-800' : '' }}">Guests</a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col md:ml-64">
        <!-- Top Bar -->
        <div class="bg-white shadow px-4 py-3 flex justify-between md:hidden">
            <button @click="open = !open" class="text-blue-700 focus:outline-none">
                ☰
            </button>
            <h1 class="font-bold text-lg">𝒱𝒾𝓁𝒾𝓂˚ʚ♡ɞ˚𝒩𝒾𝓉𝒶</h1>
        </div>

        <!-- Page Content -->
        <div class="flex-1 p-4 md:p-8 md:overflow-auto">
            @if(session('success'))
                <div class="bg-green-500 text-white rounded mb-4">{{ session('success') }}</div>
            @endif
            @yield('content')
        </div>
    </div>

    @yield('scripts')
</body>
</html>
