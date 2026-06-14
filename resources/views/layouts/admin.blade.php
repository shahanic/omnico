<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin — @yield('title', 'Omnico')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-gray-900 text-gray-300 flex flex-col py-8 px-6 fixed h-full">
        <a href="{{ route('admin.dashboard') }}" class="text-white text-2xl font-bold mb-10">
            Omnico Admin
        </a>
        <nav class="flex flex-col gap-2">
            <a href="{{ route('admin.dashboard') }}"
               class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : '' }}">
                Dashboard
            </a>
            <a href="{{ route('admin.services.index') }}"
               class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.services.*') ? 'bg-gray-700 text-white' : '' }}">
                Services
            </a>
            <a href="{{ route('admin.pages.index') }}"
               class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('admin.pages.*') ? 'bg-gray-700 text-white' : '' }}">
                Pages
            </a>
        </nav>
        <div class="mt-auto">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full text-left px-4 py-2 rounded hover:bg-red-700 hover:text-white">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- Main Content -->
    <div class="ml-64 flex-1 p-8">

        <!-- Flash Messages -->
        @if(session('success'))
            <div class="mb-6 bg-green-100 text-green-800 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        <h1 class="text-2xl font-bold text-gray-800 mb-6">@yield('title')</h1>

        @yield('content')
    </div>
</div>

</body>
</html>