<x-layout title="Reports" heading="Reports">

    <h1 class="text-2xl font-bold mb-4">Job Reports</h1>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="p-2 border">Employee</th>
                <th class="p-2 border">Position</th>
                <th class="p-2 border">Salary</th>
                <th class="p-2 border">Location</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($jobs as $job)
                <tr>
                    <td class="p-2 border">{{ $job['employee'] }}</td>
                    <td class="p-2 border">{{ $job['positions'] }}</td>
                    <td class="p-2 border">{{ $job['salary'] }}</td>
                    <td class="p-2 border">{{ $job['location'] }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

</x-layout>
