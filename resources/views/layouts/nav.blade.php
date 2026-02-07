 <x-link href="/" :active="request()->is('/')">Homepage</x-link>
 <x-link href="/about" :active="request()->is('about')">About</x-link>
 <x-link href="/project" :active="request()->is('project')">Projects</x-link>
 <x-link href="/reports" :active="request()->is('reports')">Reports</x-link>
 <x-link href="/job" :active="request()->is('job')">Jobs</x-link>
 <x-link href="/dashboard" :active="request()->is('dashboard')">Dashboard</x-link>