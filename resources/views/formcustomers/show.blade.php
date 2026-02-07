@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5">Customer Details</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        @if ($customer)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Customer ID:</strong></label>
                                        <p>{{ $customer->bkg_customer_id ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Name:</strong></label>
                                        <p>{{ $customer->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Email:</strong></label>
                                        <p>{{ $customer->email ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Phone Number:</strong></label>
                                        <p>{{ $customer->ph_number ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Room Type:</strong></label>
                                        <p>{{ $customer->room_type ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Total Numbers:</strong></label>
                                        <p>{{ $customer->total_numbers ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Date:</strong></label>
                                        <p>{{ $customer->date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Time:</strong></label>
                                        <p>{{ $customer->time ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Arrival Date:</strong></label>
                                        <p>{{ $customer->arrival_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Departure Date:</strong></label>
                                        <p>{{ $customer->depature_date ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><strong>Message:</strong></label>
                                        <p>{{ $customer->message ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if ($customer->fileupload)
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong>Photo:</strong></label><br>
                                            <img src="{{ asset('assets/upload/customers/' . $customer->fileupload) }}" alt="Customer Photo" class="img-thumbnail" style="max-width: 300px;">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <a href="{{ route('form/allcustomers/page') }}" class="btn btn-secondary">Back</a>
                                    <a href="{{ route('form/customer/edit', $customer->bkg_customer_id) }}" class="btn btn-primary">Edit</a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger">Customer not found!</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
