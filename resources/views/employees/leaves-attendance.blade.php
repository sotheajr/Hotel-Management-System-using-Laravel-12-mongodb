@extends('layouts.master')
@section('content')
<div class="page-wrapper">
    <div class="content container-fluid">

        <div class="page-header">
            <div class="row align-items-center">
                <div class="col">
                    <h4 class="card-title mt-5">Employee Attendance & Leaves</h4>
                </div>
                <div class="col">
                   <a href="{{ route('leave.create') }}" class="btn btn-primary float-right veiwbutton">Add Leave</a>
                </div>
            </div>
        </div>
         

        <div class="row">
            <div class="col-sm-12">
                <div class="card">
                    <div class="card-body table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Employee</th>
                                    <th>Status</th>
                                    <th>Leave Type / Reason</th>
                                    <th>From</th>
                                    <th>To</th>
                                    <th>No of Days</th>
                                </tr>
                            </thead>
                           <tbody>
    @forelse($leaves as $leave)
        <tr>
            <td>{{ $leave->employee->first_name ?? '-' }} {{ $leave->employee->last_name ?? '' }}</td>
            <td>{{ $leave->status }}</td>
            <td>{{ $leave->leave_type }} - {{ $leave->reason }}</td>
            <td>{{ $leave->from_date }}</td>
            <td>{{ $leave->to_date }}</td>
            <td>{{ $leave->days }}</td>
        </tr>
    @empty
        <tr>
            <td colspan="6">មិនមានក្រុមការងារដែលបានសុំច្បាប់</td>
        </tr>
    @endforelse
</tbody>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
