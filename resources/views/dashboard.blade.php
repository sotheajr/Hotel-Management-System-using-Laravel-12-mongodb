<x-layout title="Dashboard" heading="Dashboard">
    <h1 class="text-2xl font-bold mb-4">Dashboard Overview</h1>
    <p>Welcome to your dashboard! Here you can find an overview of your activities and statistics.</p>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-6">
        {{-- Card 1 --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-2">Total Projects</h2>
            <p class="text-3xl">12</p>
        </div>

        {{-- Card 2 --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-2">Active Users</h2>
            <p class="text-3xl">58</p>
        </div>

        {{-- Card 3 --}}
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-lg font-semibold mb-2">Total Tasks</h2>
            <p class="text-3xl">42</p>
        </div>
    </div>
</x-layout>