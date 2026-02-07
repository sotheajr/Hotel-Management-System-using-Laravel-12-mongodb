<x-layout title="Homepage" heading="Welcome to Homepage">
    <x-slot:heading>Welcome to Homepage</x-slot>
<h1>Welcome to my MCV</h1>
Good morning Everyone
<p> This is {{ $name }} from {{ $course }}. </p>
<p> Here are our pricing plans: </p>
<ul>
    @foreach($prices as $plan => $price)
        <li>{{ $plan }}: {{ $price }}</li>
    @endforeach
</ul>
</x-frontend.layout>