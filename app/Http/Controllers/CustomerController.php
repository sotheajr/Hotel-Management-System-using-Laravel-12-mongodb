<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Models\User;
use App\Models\RoomType;

class CustomerController extends Controller
{
    /** List all customers */
    public function allCustomers()
    {
          
          $allCustomers = Customer::all();
          $users = User::all();          
          $data = RoomType::all();
           return view('formcustomers.allcustomers', compact('users', 'data','allCustomers'));
       
    }

    /** Show add customer page */
    public function addCustomer()
    {
        $data = RoomType::all();  // MongoDB Room Types
        $users = User::all(); 
         return view('formcustomers.addcustomer', compact('users', 'data'));
       
    }

    /** Save new customer */
    public function saveCustomer(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'room_type'     => 'required|string|max:255',
            'total_numbers' => 'required|numeric',
            'date'          => 'required|string|max:255',
            'time'          => 'required|string|max:255',
            'arrival_date'  => 'required|string|max:255',
            'depature_date' => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone_number'  => 'required|string|max:20',
            'fileupload'    => 'required|file|mimes:jpg,jpeg,png,gif',
            'message'       => 'required|string|max:500',
        ]);

        try {
            $photo = $request->file('fileupload');
            $file_name = time() . '_' . $photo->getClientOriginalName();
            $photo->move(public_path('assets/upload/customers/'), $file_name);

            Customer::create([
                'name'          => $request->name,
                'room_type'     => $request->room_type,
                'total_numbers' => $request->total_numbers,
                'date'          => $request->date,
                'time'          => $request->time,
                'arrival_date'  => $request->arrival_date,
                'depature_date' => $request->depature_date,
                'email'         => $request->email,
                'ph_number'     => $request->phone_number,
                'fileupload'    => $file_name,
                'message'       => $request->message,
            ]);

            return redirect()->back()->with('success', 'Customer created successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to create customer: ' . $e->getMessage());
        }
    }

    /** Show edit page */
   /** Show edit page */
public function editCustomer($bkg_customer_id)
{
    // រក customer តាម ID
    $customerEdit = Customer::where('bkg_customer_id', $bkg_customer_id)->first();

    // បើមិនមាន customer, redirect with error
    if (!$customerEdit) {
        return redirect()->route('form/allcustomers/page')
                         ->with('error', 'Customer not found!');
    }

    // ផ្ញើទៅ view ជាមួយ $customerEdit
    return view('formcustomers.editcustomer', compact('customerEdit'));
}
     public function show($customer_id)
    {
        $customer = Customer::where('_id', $customer_id)->first();
        return view('formcustomers.show', compact('customer'));
    }

    /** Update customer */
    public function updateCustomer(Request $request)
    {
        $request->validate([
            'name'          => 'required|string|max:255',
            'room_type'     => 'required|string|max:255',
            'total_numbers' => 'required|numeric',
            'date'          => 'required|string|max:255',
            'time'          => 'required|string|max:255',
            'arrival_date'  => 'required|string|max:255',
            'depature_date' => 'required|string|max:255',
            'email'         => 'required|email|max:255',
            'phone_number'  => 'required|string|max:20',
            'message'       => 'required|string|max:500',
        ]);

        $customer = Customer::where('bkg_customer_id', $request->bkg_customer_id)->first();

        if (!$customer) {
            return redirect()->back()->with('error', 'Customer not found!');
        }

        try {
            $file_name = $customer->fileupload;

            if ($request->hasFile('fileupload')) {
                // Delete old file
                if ($customer->fileupload && file_exists(public_path('assets/upload/customers/'.$customer->fileupload))) {
                    unlink(public_path('assets/upload/customers/'.$customer->fileupload));
                }
                $photo = $request->file('fileupload');
                $file_name = time() . '_' . $photo->getClientOriginalName();
                $photo->move(public_path('assets/upload/customers/'), $file_name);
            }

            $customer->update([
                'name'          => $request->name,
                'room_type'     => $request->room_type,
                'total_numbers' => $request->total_numbers,
                'date'          => $request->date,
                'time'          => $request->time,
                'arrival_date'  => $request->arrival_date,
                'depature_date' => $request->depature_date,
                'email'         => $request->email,
                'ph_number'     => $request->phone_number,
                'fileupload'    => $file_name,
                'message'       => $request->message,
            ]);

            return redirect()->back()->with('success', 'Customer updated successfully!');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Failed to update customer: ' . $e->getMessage());
        }
    }

    /** Delete customer */
    public function deleteCustomer(Request $request)
    {
        $customer = Customer::find($request->id);
        if ($customer) {
            if ($customer->fileupload && file_exists(public_path('assets/upload/customers/'.$customer->fileupload))) {
                unlink(public_path('assets/upload/customers/'.$customer->fileupload));
            }
            $customer->delete();
        }

        return redirect()->back()->with('success', 'Customer deleted successfully!');
    }
}
