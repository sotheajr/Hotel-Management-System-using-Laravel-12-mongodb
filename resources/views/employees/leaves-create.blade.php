@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mt-5">Add Leave</h4>
                </div>
            </div>
        </div>

        <form action="{{ route('leave.store') }}" method="POST">
            @csrf
            <div class="row formtype">

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Employee Name</label>
                        <select class="form-control" name="employee_id" required>
                            <option value="">Select Employee</option>
                            @foreach($employees as $emp)
                                <option value="{{ $emp->_id }}">{{ $emp->first_name }} {{ $emp->last_name }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Leave Type</label>
                        <select class="form-control" name="leave_type" required>
                            <option value="">Select</option>
                            <option value="Casual Leave">Casual Leave</option>
                            <option value="Medical Leave">Medical Leave</option>
                            <option value="Loss Of Pay">Loss Of Pay</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>Reason</label>
                        <input type="text" class="form-control" name="reason" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>From</label>
                        <input type="date" class="form-control" name="from_date" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>To</label>
                        <input type="date" class="form-control" name="to_date" required>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label>No of Days</label>
                        <input type="number" class="form-control" name="days" min="1" required>
                    </div>
                </div>

                <div class="col-md-12 mt-3">
                    <button type="submit" class="btn btn-primary">Submit Leave</button>
                </div>

            </div>
        </form>

    </div>
</div>
@endsection
