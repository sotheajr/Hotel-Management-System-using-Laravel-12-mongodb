<?php

namespace App\Http\Controllers;

use App\Models\Leave;
use App\Models\Employee;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class LeaveController extends Controller
{
    public function index(Request $request)
{
    $employeeId = $request->input('employee_id');
    $status     = $request->input('status');

    $query = Leave::with('employee');

    if ($employeeId) {
        try {
            $query->where('employee_id', new ObjectId($employeeId));
        } catch (\Exception $e) {}
    }

    if ($status) {
        $query->where('status', $status);
    }

    $leaves = $query->get();

    return view('employees.leaves-attendance', compact('leaves'));
}


    // ADD LEAVE FORM
    public function create()
    {
        $employees = Employee::all(); // Get all employees
        return view('employees.leaves-create', compact('employees'));
    }

    // STORE LEAVE
    public function store(Request $request)
    {
        $request->validate([
            'employee_id' => 'required',
            'leave_type'  => 'required',
            'from_date'   => 'required|date',
            'to_date'     => 'required|date|after_or_equal:from_date',
            'days'        => 'required|numeric|min:1',
            'reason'      => 'required',
        ]);

        Leave::create([
            'employee_id' => new ObjectId($request->employee_id),
            'leave_type'  => $request->leave_type,
            'from_date'   => $request->from_date,
            'to_date'     => $request->to_date,
            'days'        => $request->days,
            'reason'      => $request->reason,
            'status'      => 'Pending',
        ]);

        return redirect()->route('leave.index')->with('success', 'Leave created successfully');
    }

    // EDIT LEAVE FORM
    public function edit($id)
    {
        $leave = Leave::find(new ObjectId($id));
        $employees = Employee::all();
        return view('leaves.edit', compact('leave', 'employees'));
    }

    // UPDATE LEAVE
    public function update(Request $request, $id)
    {
        Leave::where('_id', new ObjectId($id))->update([
            'leave_type' => $request->leave_type,
            'from_date'  => $request->from_date,
            'to_date'    => $request->to_date,
            'days'       => $request->days,
            'reason'     => $request->reason,
            'status'     => $request->status,
        ]);

        return redirect()->route('leave.index')->with('success', 'Leave updated');
    }

    // DELETE LEAVE
    public function destroy($id)
    {
        Leave::where('_id', new ObjectId($id))->delete();
        return back()->with('success', 'Leave deleted');
    }
}
