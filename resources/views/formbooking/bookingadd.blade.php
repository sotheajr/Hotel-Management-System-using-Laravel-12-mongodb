
@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        {{-- Flash Messages --}}
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        {{-- Validation Errors --}}
        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <strong>Validation Errors:</strong>
                <ul class="mt-2 mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
        @endif

        <div class="page-header">
            <h3 class="page-title mt-5">Add Booking</h3>
        </div>

        {{-- Booking Formula Display --}}
        <div class="row mb-4">
            <div class="col-md-12">
                <div class="card bg-light border-info">
                    <div class="card-body">
                        <h5 class="card-title text-info"><i class="fas fa-calculator"></i> Booking Price Calculation Formula</h5>
                        <hr>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>1. Service Charge (10%):</strong></p>
                                <p class="text-muted">Service Charge = (Room Rent × Total Members) × 10%</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>2. VAT - ពន្ធទំនិញ (10%):</strong></p>
                                <p class="text-muted">VAT = ((Room Rent × Total Members) + Extra Bed + Service Charge) × 10%</p>
                            </div>
                        </div>
                        <div class="row mt-2">
                            <div class="col-md-12">
                                <p><strong>3. Total Price - តម្លៃសរុប:</strong></p>
                                <p class="text-muted">Total Price = (Room Rent × Total Members) + Extra Bed + Service Charge + VAT</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('form/booking/save') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row formtype">

                {{-- Customer --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Customer</label>
                        <select name="customer_id" class="form-control" required>
                            <option disabled selected>-- Select Customer --</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->_id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Employee --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Employee</label>
                        <select name="employee_id" class="form-control" required>
                            <option disabled selected>-- Select Employee --</option>
                            @foreach($employees as $e)
                                <option value="{{ $e->_id }}">
                                    {{ $e->first_name }} {{ $e->last_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                {{-- Room --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Room</label>
                        <select name="room_id" class="form-control" required>
                            <option disabled selected>-- Select Room --</option>
                            @foreach($rooms as $r)
                                <option value="{{ $r->_id }}">{{ $r->name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                 {{-- Room Type --}}
<div class="col-md-4">
    <div class="form-group">
        <label>Room Type</label>
        <select name="room_type" class="form-control @error('room_type') is-invalid @enderror" required>
            <option disabled selected>-- Select Room Type --</option>
            @foreach ($roomTypes as $type)
                <option value="{{ $type->room_name }}"
                    {{ old('room_type') == $type->room_name ? 'selected' : '' }}>
                    {{ $type->room_name }}
                </option>
            @endforeach
        </select>
        @error('room_type')
            <small class="text-danger">{{ $message }}</small>
        @enderror
    </div>
</div>

                {{-- Total Members --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Total Members</label>
                        <input type="number" name="total_numbers" class="form-control" required>
                    </div>
                </div>

                {{-- Date --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="text" name="date" class="form-control datetimepicker" required>
                    </div>
                </div>

                {{-- Time --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Time</label>
                        <input type="text" name="time" id="datetimepicker3" class="form-control" required>
                    </div>
                </div>

                {{-- Arrival --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Arrival Date</label>
                        <input type="text" name="arrival_date" class="form-control datetimepicker" required>
                    </div>
                </div>

                {{-- Departure --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Departure Date</label>
                        <input type="text" name="depature_date" class="form-control datetimepicker" required>
                    </div>
                </div>

                {{-- Email --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                </div>

                {{-- Phone --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" name="phone_number" class="form-control" required>
                    </div>
                </div>

                {{-- File --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>File Upload (Optional)</label>
                        <input type="file" name="fileupload" class="form-control">
                    </div>
                </div>

                {{-- Message --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Message (Optional)</label>
                        <textarea name="message" class="form-control"></textarea>
                    </div>
                </div>

                {{-- Room Rent --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Room Rent (Price per room)</label>
                        <input type="number" id="room_rent" name="room_rent" class="form-control price-input" step="0.01" required>
                    </div>
                </div>

                {{-- Extra Bed --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Extra Bed Charges</label>
                        <input type="number" id="extra_bed" name="extra_bed" class="form-control price-input" step="0.01" value="0">
                    </div>
                </div>

                {{-- Service Charge (Auto-calculated: 10% of Room Rent × Total Numbers) --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>Service Charge (10% - Auto)</label>
                        <input type="number" id="service_charge" name="service_charge" class="form-control" step="0.01" readonly>
                    </div>
                </div>

                {{-- VAT (Auto-calculated: 10% of subtotal) --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label>VAT (10% - Auto)</label>
                        <input type="number" id="vat" name="vat" class="form-control" step="0.01" readonly>
                    </div>
                </div>

                {{-- Total Price (Auto-calculated) --}}
                <div class="col-md-4">
                    <div class="form-group">
                        <label><strong>Total Price</strong></label>
                        <input type="number" id="total_price" name="total_price" class="form-control" step="0.01" readonly>
                    </div>
                </div>

            <button type="submit" class="btn btn-primary mt-3">
                Create Booking
            </button>

        </form>
    </div>
</div>
@endsection
@section('script')
<script>
    $(function () {
        $('#datetimepicker3').datetimepicker({
            format: 'LT'
        });

        // Price Calculation Formula
        window.calculatePrices = function() {
            // Get values
            const roomRent = parseFloat(document.getElementById('room_rent').value) || 0;
            const totalNumbers = parseFloat(document.querySelector('input[name="total_numbers"]').value) || 0;
            const extraBed = parseFloat(document.getElementById('extra_bed').value) || 0;

            // Calculate Service Charge: (Room Rent × Total Numbers) × 10%
            const subtotalRent = roomRent * totalNumbers;
            const serviceCharge = subtotalRent * 0.10;

            // Calculate VAT: ((Room Rent × Total Numbers) + Extra Bed + Service Charge) × 10%
            const vat = (subtotalRent + extraBed + serviceCharge) * 0.10;

            // Calculate Total Price: (Room Rent × Total Numbers) + Extra Bed + Service Charge + VAT
            const totalPrice = subtotalRent + extraBed + serviceCharge + vat;

            // Update form fields
            document.getElementById('service_charge').value = serviceCharge.toFixed(2);
            document.getElementById('vat').value = vat.toFixed(2);
            document.getElementById('total_price').value = totalPrice.toFixed(2);
        };

        // Auto-populate Room Rent and Extra Bed Charges based on Room Type
        $(document).on('change', 'select[name="room_type"]', function () {
            let roomPrice = 0;
            let extraBedPrice = 0;

            switch (this.value) {
                case 'Single':
                    roomPrice = 0.02;
                    extraBedPrice = 0.01;
                    break;
                case 'Double':
                    roomPrice = 150;
                    extraBedPrice = 30;
                    break;
                case 'Quad':
                    roomPrice = 200;
                    extraBedPrice = 40;
                    break;
                case 'King':
                    roomPrice = 300;
                    extraBedPrice = 60;
                    break;
                case 'Suite':
                    roomPrice = 500;
                    extraBedPrice = 100;
                    break;
                case 'Villa':
                    roomPrice = 1000;
                    extraBedPrice = 200;
                    break;
                default:
                    roomPrice = '';
                    extraBedPrice = 0;
            }

            document.getElementById('room_rent').value = roomPrice;
            document.getElementById('extra_bed').value = extraBedPrice;
            window.calculatePrices();  // Recalculate total price after room type changes
        });

        // Add event listeners for real-time calculation using jQuery
        $(document).on('change keyup input', '#room_rent', window.calculatePrices);
        $(document).on('change keyup input', '#extra_bed', window.calculatePrices);
        $(document).on('change keyup input', 'input[name="total_numbers"]', window.calculatePrices);
    });
</script>

@endsection
