@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">
        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h3 class="page-title mt-5">Room Details</h3>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body">
                        @if ($room)
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Room ID:</strong></label>
                                        <p>{{ $room->bkg_room_id ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Room Name:</strong></label>
                                        <p>{{ $room->name ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Room Type:</strong></label>
                                        <p>{{ $room->room_type ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>AC/Non-AC:</strong></label>
                                        <p>{{ $room->ac_non_ac ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Food:</strong></label>
                                        <p>{{ $room->food ?? 'N/A' }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Bed Count:</strong></label>
                                        <p>{{ $room->bed_count ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Rent:</strong></label>
                                        <p>${{ number_format($room->rent ?? 0, 2) }}</p>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label><strong>Cancellation Charges:</strong></label>
                                        <p>{{ $room->charges_for_cancellation ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label><strong>Message:</strong></label>
                                        <p>{{ $room->message ?? 'N/A' }}</p>
                                    </div>
                                </div>
                            </div>

                            @if ($room->fileupload)
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label><strong>Room Photo:</strong></label><br>
                                            <img src="{{ asset('assets/upload/room/' . $room->fileupload) }}" alt="Room Photo" class="img-thumbnail" style="max-width: 400px;">
                                        </div>
                                    </div>
                                </div>
                            @endif

                            <div class="row mt-4">
                                <div class="col-md-12">
                                    <a href="{{ route('form/allrooms/page') }}" class="btn btn-secondary">Back</a>
                                    <a href="{{ route('form/allrooms/page') }}" class="btn btn-primary">Edit</a>
                                </div>
                            </div>
                        @else
                            <div class="alert alert-danger">Room not found!</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
