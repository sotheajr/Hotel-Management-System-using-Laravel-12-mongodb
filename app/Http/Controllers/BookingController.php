<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\User;      // Users collection
use App\Models\RoomType;  // Room Types collection
use App\Models\Customer;
use App\Models\Room;
use App\Models\Employee;
use MongoDB\BSON\ObjectId;
use DB;

class BookingController extends Controller
{
    public function allbooking()
{   
    $allBookings = Booking::with(['customer','room','employee'])->get();
    return view('formbooking.allbooking', compact('allBookings'));
}


    /** Show add booking page */
   public function bookingAdd()
{
    $customers = Customer::all();
    $employees = Employee::all();
    $rooms     = Room::all();
    $roomTypes =RoomType::all();
    return view(
        'formbooking.bookingadd',
        compact('customers', 'employees', 'rooms','roomTypes')
    );
}


    /** Show edit booking page */
    public function bookingEdit($bkg_id)
    {
        $bookingEdit = Booking::where('bkg_id',$bkg_id)->first();
        $user = User::all();
        $roomTypes = RoomType::all();
        return view('formbooking.bookingedit', compact('bookingEdit','user','roomTypes'));
    }

    /** Save new booking */
    public function saveRecord(Request $request)
{
    $request->validate([
        'customer_id'   => 'required',
        'employee_id'   => 'required',
        'room_id'       => 'required',
        'room_type'     => 'required|string|max:255',
        'total_numbers' => 'required|numeric',
        'date'          => 'required',
        'time'          => 'required',
        'arrival_date'  => 'required',
        'depature_date' => 'required',
        'email'         => 'required|email',
        'phone_number'  => 'required',
        'fileupload'    => 'nullable|file|mimes:jpeg,png,jpg,gif|max:2048',
        'message'       => 'nullable',
        'room_rent'     => 'required|numeric',
        'extra_bed'     => 'nullable|numeric',
        'service_charge' => 'nullable|numeric',
        'vat'           => 'nullable|numeric',
        'total_price'   => 'nullable|numeric',
    ]);

    try {
        $file_name = null;
        
        // Handle file upload if exists
        if ($request->hasFile('fileupload')) {
            // Create directory if it doesn't exist
            $uploadPath = public_path('/assets/upload/bookings/');
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }
            
            $photo = $request->file('fileupload');
            $file_name = time() . '_' . rand() . '.' . $photo->getClientOriginalExtension();
            $photo->move($uploadPath, $file_name);
        }

        // Calculate prices based on formula
        $roomRent = (float)$request->room_rent;
        $totalNumbers = (float)$request->total_numbers;
        $extraBed = (float)($request->extra_bed ?? 0);
        
        $subtotalRent = $roomRent * $totalNumbers;
        $serviceCharge = $subtotalRent * 0.10;
        $vat = ($subtotalRent + $extraBed + $serviceCharge) * 0.10;
        $totalPrice = $subtotalRent + $extraBed + $serviceCharge + $vat;

        Booking::create([
            'customer_id'   => new ObjectId($request->customer_id),
            'employee_id'   => new ObjectId($request->employee_id),
            'room_id'       => new ObjectId($request->room_id),
            'room_type'     => $request->room_type,
            'total_numbers' => $request->total_numbers,
            'date'          => $request->date,
            'time'          => $request->time,
            'arrival_date'  => $request->arrival_date,
            'depature_date' => $request->depature_date,
            'email'         => $request->email,
            'ph_number'     => $request->phone_number,
            'fileupload'    => $file_name,
            'message'       => $request->message ?? '',
            'room_rent'     => $roomRent,
            'extra_bed'     => $extraBed,
            'service_charge' => $serviceCharge,
            'vat'           => $vat,
            'total_price'   => $totalPrice,
        ]);

        return back()->with('success', 'Booking created successfully!');
    } catch (\Exception $e) {
        \Log::error('Booking Error: ' . $e->getMessage());
        return back()->with('error', 'Booking creation failed: ' . $e->getMessage());
    }
}


      public function updateRecord(Request $request)
{
    $booking = Booking::where('bkg_id', $request->bkg_id)->first();

    if (!$booking) {
        return back()->with('error', 'Booking not found!');
    }

    if ($request->hasFile('fileupload')) {
        if ($booking->fileupload && file_exists(public_path('assets/upload/bookings/'.$booking->fileupload))) {
            unlink(public_path('assets/upload/bookings/'.$booking->fileupload));
        }

        $photo = $request->file('fileupload');
        $file_name = rand() . '.' . $photo->getClientOriginalExtension();
        $photo->move(public_path('assets/upload/bookings/'), $file_name);
    } else {
        $file_name = $booking->fileupload;
    }

    // Calculate prices based on formula
    $roomRent = (float)($request->room_rent ?? $booking->room_rent ?? 0);
    $totalNumbers = (float)$request->total_numbers;
    $extraBed = (float)($request->extra_bed ?? 0);
    
    $subtotalRent = $roomRent * $totalNumbers;
    $serviceCharge = $subtotalRent * 0.10;
    $vat = ($subtotalRent + $extraBed + $serviceCharge) * 0.10;
    $totalPrice = $subtotalRent + $extraBed + $serviceCharge + $vat;

    $booking->update([
        'customer_id'   => new ObjectId($request->customer_id),
        'employee_id'   => new ObjectId($request->employee_id),
        'room_id'       => new ObjectId($request->room_id),
        'total_numbers' => $request->total_numbers,
        'date'          => $request->date,
        'time'          => $request->time,
        'arrival_date'  => $request->arrival_date,
        'depature_date' => $request->depature_date,
        'email'         => $request->email,
        'ph_number'     => $request->phone_number,
        'fileupload'    => $file_name,
        'message'       => $request->message,
        'room_rent'     => $roomRent,
        'extra_bed'     => $extraBed,
        'service_charge' => $serviceCharge,
        'vat'           => $vat,
        'total_price'   => $totalPrice,
    ]);

    return back()->with('success', 'Booking updated successfully!');
}



    /** Delete booking */
    public function deleteRecord(Request $request)
    {
        try {
            $bookings = Booking::find($request->id);
            if ($bookings) {
                if ($bookings->fileupload && file_exists(public_path('assets/upload/bookings/'.$bookings->fileupload))) {
                    unlink(public_path('assets/upload/bookings/'.$bookings->fileupload));
                }
                $bookings->delete();
            }
            session()->flash('success', 'Booking deleted successfully!');
            return redirect()->back();
        } catch(\Exception $e) {
            session()->flash('error', 'Booking delete failed!');
            \Log::error($e->getMessage());
            return redirect()->back();
        }
    }
}
