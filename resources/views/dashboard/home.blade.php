@extends('layouts.master')

@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        {{-- PAGE HEADER --}}
        <div class="page-header">
            <div class="row">
                <div class="col-sm-12 mt-5">
                    <h6>{{ "Today is " . date("l, M. d, Y.") }}</h6>
                    <h3 class="page-title mt-3">
                        {{ date('H') < 12 ? 'Good Morning,' : (date('H') < 16 ? 'Good Afternoon,' : 'Good Evening,') }}
                        {{ Auth::user()->name }}!
                    </h3>
                    <ul class="breadcrumb">
                        <li class="breadcrumb-item active">Dashboard</li>
                    </ul>
                </div>
            </div>
        </div>

             {{-- DASHBOARD CARDS --}}
        <div class="row">
            @php
                $cards = [
                    ['count' => $totalEmployees, 'label' => 'Employees', 'icon' => 'users', 'color' => 'bg-success', 'route' => route('employee.index')],
                    ['count' => $totalBookings, 'label' => 'Total Bookings', 'icon' => 'calendar', 'color' => 'bg-primary', 'route' => route('form/allbooking')],
                    ['count' => $availableRooms, 'label' => 'Available Rooms', 'icon' => 'home', 'color' => 'bg-warning', 'route' => route('form/allrooms/page')],
                    ['count' => $totalCustomers, 'label' => 'Customers', 'icon' => 'file-text', 'color' => 'bg-info', 'route' => route('form/allcustomers/page')],
                    ['count' => number_format($totalCollections, 2), 'label' => 'Collections', 'icon' => 'dollar-sign', 'color' => 'bg-danger', 'route' => route('payments.index')],
                    ['count' => $totalUsers ?? 0, 'label' => 'Users', 'icon' => 'user', 'color' => 'bg-secondary', 'route' => route('users/list/page')],
                ];
            @endphp

            @foreach ($cards as $card)
            <div class="col-xl-2 col-sm-6 col-12 mb-3">
                <a href="{{ $card['route'] }}" class="text-decoration-none" data-bs-toggle="tooltip" data-bs-placement="top" title="Click to view {{ $card['label'] }}">
                    <div class="card text-white {{ $card['color'] }} h-100 card-hover">
                        <div class="card-body d-flex justify-content-between align-items-center">
                            <div>
                                <h3 class="card_widget_header">
                                    {{ $card['label'] == 'Collections' ? '$' . $card['count'] : $card['count'] }}
                                </h3>
                                <h6>{{ $card['label'] }}</h6>
                            </div>
                            <div>
                                <i data-feather="{{ $card['icon'] }}" class="feather-32"></i>
                            </div>
                        </div>
                    </div>
                </a>
            </div>
            @endforeach
        </div>
        
    {{-- Bookings Table --}}
        <div class="row mt-4" >
            <div class="col-sm-12">
                <div class="card card-table">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="datatable table table-stripped table-hover table-center mb-0">
                                <thead>
                                    <tr>
                                        <th>Booking ID</th>
                                        <th>Customer</th>
                                        <th>Total Members</th>
                                        <th>Email</th>
                                        <th>Phone</th>
                                        <th>Room Rent</th>
                                        <th>Extra Bed</th>
                                        <th>Service Charge (10%)</th>
                                        <th>VAT (10%)</th>
                                        <th>Total Price</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($allBookings as $booking)
                                    <tr>
                                        <td>{{ $booking->bkg_id }}</td>
                                        <td>{{ $booking->customer->name ?? 'N/A' }}</td>
                                        <td>{{ $booking->total_numbers }}</td>
                                        <td>{{ $booking->email }}</td>
                                        <td>{{ $booking->ph_number }}</td>
                                        <td>${{ number_format($booking->room_rent, 2) }}</td>
                                        <td>${{ number_format($booking->extra_bed, 2) }}</td>
                                        <td>${{ number_format($booking->service_charge, 2) }}</td>
                                        <td>${{ number_format($booking->vat, 2) }}</td>
                                        <td>${{ number_format($booking->total_price, 2) }}</td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

{{-- Feather icons --}}
<script>
    feather.replace();

    // Enable Bootstrap tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
      return new bootstrap.Tooltip(tooltipTriggerEl)
    })
</script>

{{-- Hover effect for cards --}}
<style>
.card-hover:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.2);
    transition: all 0.3s ease-in-out;
}
.card-hover {
    transition: all 0.3s ease-in-out;
}
.feather-32 {
    width: 32px;
    height: 32px;
}
</style>
@endsection
