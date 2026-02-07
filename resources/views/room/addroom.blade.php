@extends('layouts.master')
@section('content')
    <div class="page-wrapper">
        <div class="content container-fluid">
            @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
            <div class="page-header">
                <div class="row align-items-center">
                    <div class="col">
                        <h3 class="page-title mt-5">Add Room</h3>
                    </div>
                </div>
            </div>
            <form action="{{ route('form/room/save') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="row">
                    <div class="col-lg-12">
                        <div class="row formtype">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Name</label>
                                    <input 
                                         list="userNames"
                                         name="name"
                                         class="form-control @error('name') is-invalid @enderror"
                                         placeholder="Enter name room"
                                         value="{{ old('name') }}"
                                     >
                                     
                                     <datalist id="userNames">
                                         @foreach ($user as $users)
                                             <option value="{{ $users->name }}">
                                         @endforeach
                                     </datalist>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Room Type</label>
                                    <select class="form-control @error('room_type') is-invalid @enderror" id="room_type" name="room_type">
                                        <option selected disabled> --Select Room Type-- </option>
                                            @foreach ($data as $items )
                                            <option value="{{ $items->room_name }}">{{ $items->room_name }}</option>
                                            @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>AC/NON-AC</label>
                                    <select class="form-control @error('ac_non_ac') is-invalid @enderror" id="ac_non_ac" name="ac_non_ac">
                                        <option disabled selected>--Select--</option>
                                        <option value="AC">AC</option>
                                        <option value="NON-AC">NON-AC</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Food</label>
                                    <select class="form-control @error('food') is-invalid @enderror" id="food" name="food">
                                        <option disabled selected>--Select--</option>
                                        <option value="Free Breakfast">Free Breakfast</option>
                                        <option value="Free Lunch">Free Lunch</option>
                                        <option value="Free Dinner">Free Dinner</option>
                                        <option value="Free Breakfast & Dinner">Free Breakfast & Dinner</option>
                                        <option value="Free Welcome Drink">Free Welcome Drink</option>
                                        <option value="No Free Food">No Free Food</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Bed Count</label>
                                    <select class="form-control @error('bed_count') is-invalid @enderror" id="bed_count" name="bed_count">
                                        <option disabled selected>--Select--</option>
                                        <option value="1">1</option>
                                        <option value="2">2</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Charges For cancellation</label>
                                    <select class="form-control @error('charges_for_cancellation') is-invalid @enderror" id="charges_for_cancellation" name="charges_for_cancellation">
                                        <option disabled selected> --Select--</option>
                                        <option value="Free">Free</option>
                                        <option value="5% Before 24Hours">5% Before 24Hours</option>
                                        <option value="No Cancellation Allow">No Cancellation Allow</option>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                     <label>Price Room ($)</label>
                                      <input 
                                          type="text" 
                                          class="form-control @error('rent') is-invalid @enderror" 
                                          id="rent" 
                                          name="rent" 
                                          value="{{ old('rent') }}"
                                          readonly
                                      >
                            </div>
                           </div>
                            <div class="col-md-4">
                            <div class="form-group">
                                <label>File Upload</label>
                                <div class="custom-file mb-3">
                                    <input type="file" class="custom-file-input @error('fileupload') is-invalid @enderror" id="fileupload" name="fileupload">
                                    <label class="custom-file-label" for="fileupload">Choose file</label>
                                </div>
                            </div>
                        </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Message</label>
                                    <textarea class="form-control @error('message') is-invalid @enderror" rows="1.5" id="message" name="message" value="{{ old('message') }}"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary buttonedit ml-2">Save</button>
                <button type="button" class="btn btn-primary buttonedit">Cancel</button>
            </form>
        </div>
    </div>
@endsection
@section('script')
<script>
    // Display selected file name
    document.querySelectorAll('.custom-file-input').forEach(function(input){
        input.addEventListener('change', function(e){
            let fileName = e.target.files[0].name;
            let label = e.target.nextElementSibling;
            label.textContent = fileName;
        });
    });

    document.getElementById('room_type').addEventListener('change', function () {
        let price = 0;

        switch (this.value) {
            case 'Single':
                price = 100;
                break;
            case 'Double':
                price = 150;
                break;
            case 'Quad':
                price = 200;
                break;
            case 'King':
                price = 300;
                break;
            case 'Suite':
                price = 500;
                break;
            case 'Villa':
                price = 1000;
                break;
            default:
                price = '';
        }

        document.getElementById('rent').value = price;
    });

    // Display selected file name
    document.querySelectorAll('.custom-file-input').forEach(function(input){
        input.addEventListener('change', function(e){
            let fileName = e.target.files[0].name;
            let label = e.target.nextElementSibling;
            label.textContent = fileName;
        });
    });


</script>
@endsection