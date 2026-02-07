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
            <h3 class="page-title mt-5">Edit Customer</h3>
        </div>

        <form action="{{ route('form/customer/update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row formtype">

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Customer ID</label>
                        <input class="form-control" type="text" name="bkg_customer_id" value="{{ $customerEdit->bkg_customer_id }}" readonly>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Name</label>
                        <input class="form-control" type="text" name="name" value="{{ $customerEdit->name }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Room Type</label>
                        <select class="form-control" name="room_type">
                            <option selected value="{{ $customerEdit->room_type }}">{{ $customerEdit->room_type }}</option>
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
                        <input class="form-control" type="number" name="total_numbers" value="{{ $customerEdit->total_numbers }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Date</label>
                        <input type="text" class="form-control datetimepicker" name="date" value="{{ $customerEdit->date }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Time</label>
                        <input type="text" class="form-control datetimepicker" id="datetimepicker3" name="time" value="{{ $customerEdit->time }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Arrival Date</label>
                        <input type="text" class="form-control datetimepicker" name="arrival_date" value="{{ $customerEdit->arrival_date }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Depature Date</label>
                        <input type="text" class="form-control datetimepicker" name="depature_date" value="{{ $customerEdit->depature_date }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" class="form-control" name="email" value="{{ $customerEdit->email }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Phone Number</label>
                        <input type="text" class="form-control" name="phone_number" value="{{ $customerEdit->ph_number }}">
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>File Upload</label>
                        <div class="custom-file mb-3">
                            <input type="file" class="custom-file-input" id="customFile" name="fileupload" onchange="previewImage(event)">
                            <input type="hidden" name="hidden_fileupload" value="{{ $customerEdit->fileupload }}">
                            <label class="custom-file-label" for="customFile">Choose file</label>
                        </div>
                        <div class="mt-2">
                            <img id="preview" class="avatar-img rounded-circle" src="{{ URL::to('/assets/upload/customers/'.$customerEdit->fileupload) }}" alt="Preview Image" style="width:60px;height:60px;">
                        </div>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Message</label>
                        <textarea class="form-control" rows="1.5" name="message">{{ $customerEdit->message }}</textarea>
                    </div>
                </div>

            </div>

            <button type="submit" class="btn btn-primary mt-3">Update</button>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
    $(function() {
        $('#datetimepicker3').datetimepicker({ format: 'LT' });
    });

    function previewImage(event) {
        var reader = new FileReader();
        reader.onload = function(){
            var output = document.getElementById('preview');
            output.src = reader.result;
            output.style.display = 'block';
        };
        reader.readAsDataURL(event.target.files[0]);
    }
</script>
@endsection
