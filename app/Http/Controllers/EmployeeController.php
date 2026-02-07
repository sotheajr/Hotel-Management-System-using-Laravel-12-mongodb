<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use Illuminate\Http\Request;
use MongoDB\BSON\ObjectId;

class EmployeeController extends Controller
{
    // LIST + SEARCH
    public function index(Request $request)
    {
        $query = Employee::query();

        if ($request->search) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {

                // Search by MongoDB ID
                if (preg_match('/^[a-f\d]{24}$/i', $search)) {
                    $q->orWhere('_id', new ObjectId($search));
                }

                // Search by text fields
                $q->orWhere('first_name', 'like', "%{$search}%")
                  ->orWhere('last_name', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%")
                  ->orWhere('role', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%");

                // Search by salary
                if (is_numeric($search)) {
                    $q->orWhere('salary', (float)$search);
                }
            });
        }

        $employees = $query->get();
        return view('employees.employees_list', compact('employees'));
    }

    // CREATE FORM
    public function create()
    {
        return view('employees.employee_add');
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required',
            'last_name'  => 'required',
            'phone'      => 'required',
            'role'       => 'required',
            'salary'     => 'required|numeric',
            'address'    => 'required',
            'image'      => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();

            // ✅ save to assets/upload/employees
            $image->move(public_path('assets/upload/employees'), $imageName);

            $imagePath = 'assets/upload/employees/'.$imageName;
        }

        Employee::create([
            'first_name' => $request->first_name,
            'last_name'  => $request->last_name,
            'phone'      => $request->phone,
            'role'       => $request->role,
            'salary'     => (float)$request->salary,
            'address'    => $request->address,
            'image'      => $imagePath,
        ]);

        return redirect()->route('employee.index')
            ->with('success', 'Employee created successfully');
    }

    // EDIT FORM
    public function edit($id)
    {
        $employee = Employee::find(new ObjectId($id));
        return view('employees.employee_add', compact('employee'));
    }
    public function show($id)
{
    $employee = Employee::find(new ObjectId($id));

    if (!$employee) {
        return redirect()->route('employee.index')
            ->with('error', 'Employee not found');
    }

    return view('employees.employee_show', compact('employee'));
}

    // UPDATE
    public function update(Request $request, $id)
    {
        $employee = Employee::find(new ObjectId($id));

        $data = $request->only([
            'first_name','last_name','phone','role','salary','address'
        ]);

        if ($request->hasFile('image')) {

            // delete old image
            if ($employee->image && file_exists(public_path($employee->image))) {
                unlink(public_path($employee->image));
            }

            $image = $request->file('image');
            $imageName = time().'_'.$image->getClientOriginalName();
            $image->move(public_path('assets/upload/employees'), $imageName);

            $data['image'] = 'assets/upload/employees/'.$imageName;
        }

        $employee->update($data);

        return redirect()->route('employee.index')
            ->with('success', 'Employee updated successfully');
    }

    // DELETE
    public function destroy($id)
    {
        $employee = Employee::find(new ObjectId($id));

        if ($employee->image && file_exists(public_path($employee->image))) {
            unlink(public_path($employee->image));
        }

        $employee->delete();

        return back()->with('success', 'Employee deleted successfully');
    }
}
