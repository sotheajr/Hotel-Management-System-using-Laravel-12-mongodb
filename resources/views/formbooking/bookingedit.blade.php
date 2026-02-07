@extends('layouts.master')
@section('content')
    <style>
        .avatar {
            background-color: #aaa;
            border-radius: 50%;
            color: #fff;
            display: inline-block;
            font-weight: 500;
            height: 38px;
            line-height: 38px;
            margin: -38px 10px 0 0;
            text-align: center;
            text-decoration: none;
            text-transform: uppercase;
            vertical-align: middle;
            width: 38px;
            position: relative;
            white-space: nowrap;
            z-index: 2;
        }
    </style>
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title mt-5">Edit Booking</h3>
                    </div>
                </div>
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

            <form action="{{ route('form/booking/update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row formtype">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Booking ID</label>
                                    <input class="form-control" type="text" name="bkg_id" value="{{ $bookingEdit->bkg_id }}" readonly>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input class="form-control" type="text" name="name" value="{{ $bookingEdit->name }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Room Type</label>
                                    <select class="form-control" id="sel2" name="room_type">
                                        <option selected value="{{ $bookingEdit->room_type }}">{{ $bookingEdit->room_type }}</option>
                                        <option value="Single">Single</option>
                                        <option value="Double">Double</option>
                                        <option value="Quad">Quad</option>
                                        <option value="King">King</option>
                                        <option value="Suite">Suite</option>
                                        <option value="Villa">Villa</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Total Members</label>
                                    <input class="form-control" type="number" name="total_numbers" value="{{ $bookingEdit->total_numbers }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Date</label>
                                    <div class="cal-icon">
                                        <input type="text" class="form-control datetimepicker" name="date" value="{{ $bookingEdit->date }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Time</label>
                                    <div class="time-icon">
                                        <input type="text" class="form-control" id="datetimepicker3" name="time" value="{{ $bookingEdit->time }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Arrival Date</label>
                                    <div class="cal-icon">
                                        <input type="text" class="form-control datetimepicker" name="arrival_date" value="{{ $bookingEdit->arrival_date }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Depature Date</label>
                                    <div class="cal-icon">
                                        <input type="text" class="form-control datetimepicker" name="depature_date" value="{{ $bookingEdit->depature_date }}">
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="text" class="form-control" id="email" name="email" value="{{ $bookingEdit->email }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" id="phone_number" name="phone_number" value="{{ $bookingEdit->ph_number }}">
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>File Upload</label>
                                    <div class="custom-file mb-3">
                                        <input type="file" class="custom-file-input" id="customFile" name="fileupload">
                                        <input type="hidden" class="form-control" name="hidden_fileupload" value="{{ $bookingEdit->fileupload }}">
                                        <a href="profile.html" class="avatar avatar-sm mr-2">
                                            <img class="avatar-img rounded-circle" src="{{ URL::to('/assets/upload/bookings/'.$bookingEdit->fileupload) }}" alt="{{ $bookingEdit->fileupload }}">
                                        </a>
                                        <label class="custom-file-label" for="customFile">Choose file</label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea class="form-control" rows="1.5" id="message" name="message">{{ $bookingEdit->message }}</textarea>
                                </div>
                            </div>

                            {{-- Room Rent --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Room Rent (Price per room)</label>
                                    <input type="number" id="room_rent" name="room_rent" class="form-control price-input" step="0.01" value="{{ $bookingEdit->room_rent ?? 0 }}" required>
                                </div>
                            </div>

                            {{-- Extra Bed --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Extra Bed Charges</label>
                                    <input type="number" id="extra_bed" name="extra_bed" class="form-control price-input" step="0.01" value="{{ $bookingEdit->extra_bed ?? 0 }}">
                                </div>
                            </div>

                            {{-- Service Charge (Auto-calculated: 10% of Room Rent × Total Numbers) --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Service Charge (10% - Auto)</label>
                                    <input type="number" id="service_charge" name="service_charge" class="form-control" step="0.01" value="{{ $bookingEdit->service_charge ?? 0 }}" readonly>
                                </div>
                            </div>

                            {{-- VAT (Auto-calculated: 10% of subtotal) --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>VAT (10% - Auto)</label>
                                    <input type="number" id="vat" name="vat" class="form-control" step="0.01" value="{{ $bookingEdit->vat ?? 0 }}" readonly>
                                </div>
                            </div>

                            {{-- Total Price (Auto-calculated) --}}
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label><strong>Total Price</strong></label>
                                    <input type="number" id="total_price" name="total_price" class="form-control" step="0.01" value="{{ $bookingEdit->total_price ?? 0 }}" readonly>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary buttonedit">Update</button>
            </form>
        </div>
    </div>
    @section('script')
    <script>
        $(function() {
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
                        roomPrice = 100;
                        extraBedPrice = 20;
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

            // Calculate on page load
            window.calculatePrices();
        });
        </script>
    @endsection
@endsection