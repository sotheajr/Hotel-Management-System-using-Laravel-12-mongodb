<!DOCTYPE html>
<html lang="en" class="h-full bg-gray-100">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'App' }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//unpkg.com/alpinejs" defer></script>
</head>

<body class="h-full">
<div class="min-h-full">

<!-- NAVBAR -->
<nav class="bg-gray-800">
<div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
<div class="flex h-16 items-center justify-between">

    <!-- LEFT -->
    <div class="flex items-center">
        <div class="shrink-0 text-white font-bold">
            {{ env('APP_NAME') }}
        </div>

        <div class="hidden md:block ml-10">
            <div class="flex space-x-4">
                @include('layouts.nav')
            </div>
        </div>
    </div>

    <!-- RIGHT -->
    <div class="flex items-center space-x-4">

        @guest
            <!-- LOGIN -->
            <a href="{{ route('login') }}"
               class="text-gray-300 hover:text-white">Login</a>

            <!-- REGISTER -->
            <a href="{{ route('register.store') }}"
               class="bg-indigo-600 text-white px-3 py-1 rounded">
               Register
            </a>
        @endguest


       @auth
<div x-data="{ open: false }" class="relative">
    <button @click="open = !open"
            class="flex items-center text-white space-x-2">
        <img class="w-8 h-8 rounded-full"
             src="{{ Auth::user()->profile ? asset(Auth::user()->profile) : 'https://i.pravatar.cc/40' }}">
        <span>{{ Auth::user()->name }}</span>
    </button>

    <!-- dropdown -->
    <div x-show="open"
         @click.away="open = false"
         x-transition
         class="absolute right-0 mt-2 w-40 bg-white rounded shadow">

        <a href="{{ route('profile') }}"
           class="block px-4 py-2 hover:bg-gray-100">
           Profile
        </a>

        <a href="{{ route('logout') }}"
           onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
           class="block px-4 py-2 hover:bg-gray-100">
           Logout
        </a>

        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
            @csrf
        </form>

    </div>
</div>
@endauth


    </div>

</div>
</div>
</nav>


<!-- HEADER -->
<header class="bg-white shadow">
<div class="mx-auto max-w-7xl px-4 py-6">
    @isset($heading)
        <h1 class="text-3xl font-bold text-gray-900">
            {{ $heading }}
        </h1>
    @endisset
</div>
</header>

<!-- CONTENT -->
<main>
<div class="mx-auto max-w-7xl px-4 py-6">
    {{ $slot }}
</div>
</main>

</div>
</body>
</html>
