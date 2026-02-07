@extends('layouts.master')
@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <div class="mt-5">
                            <h4 class="card-title float-left mt-2">Appointments</h4>
                            <a href="{{ route('form/booking/add') }}" class="btn btn-primary float-right veiwbutton ">Add Booking</a>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-sm-12">
                    <div class="card card-table">
                        <div class="card-body booking_card">
                            <div class="table-responsive">
                                <table class="datatable table table-stripped table table-hover table-center mb-0">
                                    <thead>
                                        <tr>
                                            <th>Booking ID</th>
                                            <th>Customer Name</th>
                                            <th>Employee</th>
                                            <th>Room </th>
                                             <th>Room Type</th>
                                            <th>Total Numbers</th>
                                            <th>Date</th>
                                            <th>Time</th>
                                            <th>Arrival Date</th>
                                            <th>Depature Date</th>
                                            <th>Email</th>
                                            <th>Ph.Number</th>
                                            <th>Status</th>
                                            <th class="text-right">Actions</th>
                                        </tr>
                                    </thead>
                                                  <tbody>
@foreach ($allBookings as $booking)
<tr>
    <td>{{ $booking->bkg_id }}</td>

    {{-- Customer --}}
    <td>
    @if($booking->customer)
        <a href="{{ route('customer.show', $booking->customer->id) }}">
            {{ $booking->customer->name }}
        </a>
    @else
        N/A
    @endif
</td>

   <td>
    @if($booking->employee)
        <a href="{{ route('employee.show', $booking->employee->id) }}">
            {{ $booking->employee->first_name ?? '' }} {{ $booking->employee->last_name ?? '' }}
        </a>
    @else
        N/A
    @endif
</td>


    <td>
    <a href="{{ optional($booking->room)->id ? route('room.show', optional($booking->room)->id) : '#' }}">
        {{ optional($booking->room)->name ?? 'N/A' }}
    </a>
</td>


    {{-- Room Type --}}
    <td>{{ $booking->room_type }}</td>

    {{-- Total Numbers --}}
    <td>{{ $booking->total_numbers }}</td>

    {{-- Date --}}
    <td>{{ $booking->date }}</td>

    {{-- Time --}}
    <td>{{ $booking->time }}</td>

    {{-- Arrival Date --}}
    <td>{{ $booking->arrival_date }}</td>

    {{-- Departure Date --}}
    <td>{{ $booking->depature_date }}</td>

    {{-- Email --}}
    <td>{{ $booking->email }}</td>

    {{-- Phone --}}
    <td>{{ $booking->ph_number }}</td>

    {{-- Status --}}
    <td><span class="badge badge-success">Active</span></td>

    {{-- Actions --}}
    <td class="text-right">
        <div class="dropdown dropdown-action">
            <a href="#" class="action-icon dropdown-toggle" data-toggle="dropdown">
                <i class="fas fa-ellipsis-v"></i>
            </a>
            <div class="dropdown-menu dropdown-menu-right">
                <a class="dropdown-item viewBooking" 
                   href="#"
                   data-toggle="modal"
                   data-target="#view_booking"
                   data-id="{{ $booking->_id }}"
                   data-bkg-id="{{ $booking->bkg_id }}"
                   data-customer="{{ $booking->customer->name ?? 'N/A' }}"
                   data-employee="{{ ($booking->employee->first_name ?? '') }} {{ ($booking->employee->last_name ?? '') }}"
                   data-room="{{ $booking->room->name ?? 'N/A' }}"
                   data-room-type="{{ $booking->room_type }}"
                   data-total-numbers="{{ $booking->total_numbers }}"
                   data-date="{{ $booking->date }}"
                   data-time="{{ $booking->time }}"
                   data-arrival="{{ $booking->arrival_date }}"
                   data-departure="{{ $booking->depature_date }}"
                   data-email="{{ $booking->email }}"
                   data-phone="{{ $booking->ph_number }}"
                   data-room-rent="{{ $booking->room_rent }}"
                   data-extra-bed="{{ $booking->extra_bed }}"
                   data-service-charge="{{ $booking->service_charge }}"
                   data-vat="{{ $booking->vat }}"
                   data-total-price="{{ $booking->total_price }}">
                    <i class="fas fa-eye"></i> View Details
                </a>
                <a class="dropdown-item" href="{{ url('form/booking/edit/'.$booking->bkg_id) }}">
                    <i class="fas fa-pencil-alt"></i> Edit
                </a>
                <a class="dropdown-item" href="{{ route('payments.create-from-booking', $booking->_id) }}">
                    <i class="fas fa-money-bill-wave"></i> Payment
                </a>
                <a class="dropdown-item bookingDelete"
                   data-toggle="modal"
                   data-target="#delete_asset"
                   data-id="{{ $booking->_id }}"
                   data-bkg-id="{{ $booking->bkg_id }}"
                   data-fileupload="{{ $booking->fileupload }}">
                    <i class="fas fa-trash-alt"></i> Delete
                </a>
            </div>
        </div>
    </td>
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

        {{-- View Details Modal --}}
        <div id="view_booking" class="modal fade" role="dialog">
            <div class="modal-dialog modal-lg modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header bg-info text-white">
                        <h5 class="modal-title">Booking Details - <span id="view_bkg_id"></span></h5>
                        <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Booking ID:</strong> <span id="view_bkg_id_detail"></span></p>
                                <p><strong>Customer:</strong> <span id="view_customer"></span></p>
                                <p><strong>Employee:</strong> <span id="view_employee"></span></p>
                                <p><strong>Room:</strong> <span id="view_room"></span></p>
                                <p><strong>Room Type:</strong> <span id="view_room_type"></span></p>
                                <p><strong>Total Members:</strong> <span id="view_total_numbers"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Date:</strong> <span id="view_date"></span></p>
                                <p><strong>Time:</strong> <span id="view_time"></span></p>
                                <p><strong>Arrival Date:</strong> <span id="view_arrival"></span></p>
                                <p><strong>Departure Date:</strong> <span id="view_departure"></span></p>
                                <p><strong>Email:</strong> <span id="view_email"></span></p>
                                <p><strong>Phone:</strong> <span id="view_phone"></span></p>
                            </div>
                        </div>
                        <hr>
                        <div class="row">
                            <div class="col-md-12">
                                <h6 class="text-info"><i class="fas fa-calculator"></i> Price Details</h6>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Room Rent:</strong> $<span id="view_room_rent"></span></p>
                                <p><strong>Extra Bed:</strong> $<span id="view_extra_bed"></span></p>
                                <p><strong>Service Charge (10%):</strong> $<span id="view_service_charge"></span></p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>VAT (10%):</strong> $<span id="view_vat"></span></p>
                                <p><strong class="text-success"><i class="fas fa-money-bill-wave"></i> Total Price:</strong> $<span id="view_total_price" class="text-success font-weight-bold"></span></p>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <a href="#" id="payment_btn" class="btn btn-primary">
                            <i class="fas fa-money-bill-wave"></i> Payment
                        </a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Model delete --}}
        <div id="delete_asset" class="modal fade delete-modal" role="dialog">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <form action="{{ route('form/booking/delete') }}" method="POST">
                        @csrf
                        <div class="modal-body text-center"> <img src="{{ URL::to('assets/img/sent.png') }}" alt="" width="50" height="46">
                            <h3 class="delete_class">Are you sure want to delete this Booking?</h3>
                            <p class="text-muted">Booking ID: <strong id="delete_bkg_id"></strong></p>
                            <div class="m-t-20">
                                <a href="#" class="btn btn-white" data-dismiss="modal">Close</a>
                                <input class="form-control" type="hidden" id="e_id" name="id" value="">
                                <input class="form-control" type="hidden" id="e_bkg_id" name="bkg_id" value="">
                                <input class="form-control" type="hidden" id="e_fileupload" name="fileupload" value="">
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
        {{-- End Model delete --}}
        
    </div>
    @section('script')
    {{-- View and Delete Modal Scripts --}}
    <script>
        // Store the current booking ID for payment
        let currentBookingId = null;

        // View Booking Details
        $(document).on('click', '.viewBooking', function(e) {
            e.preventDefault();
            
            currentBookingId = $(this).data('id');
            
            $('#view_bkg_id').text($(this).data('bkg-id'));
            $('#view_bkg_id_detail').text($(this).data('bkg-id'));
            $('#view_customer').text($(this).data('customer'));
            $('#view_employee').text($(this).data('employee'));
            $('#view_room').text($(this).data('room'));
            $('#view_room_type').text($(this).data('room-type'));
            $('#view_total_numbers').text($(this).data('total-numbers'));
            $('#view_date').text($(this).data('date'));
            $('#view_time').text($(this).data('time'));
            $('#view_arrival').text($(this).data('arrival'));
            $('#view_departure').text($(this).data('departure'));
            $('#view_email').text($(this).data('email'));
            $('#view_phone').text($(this).data('phone'));
            
            $('#view_room_rent').text(parseFloat($(this).data('room-rent')).toFixed(2));
            $('#view_extra_bed').text(parseFloat($(this).data('extra-bed')).toFixed(2));
            $('#view_service_charge').text(parseFloat($(this).data('service-charge')).toFixed(2));
            $('#view_vat').text(parseFloat($(this).data('vat')).toFixed(2));
            $('#view_total_price').text(parseFloat($(this).data('total-price')).toFixed(2));
            
            // Set the payment button link
            $('#payment_btn').attr('href', "{{ route('payments.create-from-booking', ':id') }}".replace(':id', currentBookingId));
        });

        // Payment Button Click
        $(document).on('click', '#payment_btn', function() {
            if (currentBookingId) {
                window.location.href = $(this).attr('href');
            }
        });

        // Delete Booking
        $(document).on('click', '.bookingDelete', function() {
            $('#e_id').val($(this).data('id'));
            $('#e_bkg_id').val($(this).data('bkg-id'));
            $('#delete_bkg_id').text($(this).data('bkg-id'));
            $('#e_fileupload').val($(this).data('fileupload'));
        });
    </script>
    @endsection
@endsection