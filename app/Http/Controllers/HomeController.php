<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Room;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Employee;
use App\Models\User;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
{
    $totalEmployees = Employee::count();
    $totalBookings = Booking::count();
    $availableRooms = Room::whereDoesntHave('bookings', function($q) {
        $q->where('status', 'active');
    })->count();
    $totalCustomers = Customer::count();
    $totalCollections = Payment::sum('amount');
    $allBookings = Booking::with('room')->latest()->limit(10)->get();
    $totalUsers = User::count();
    return view('dashboard.home', compact(
        'totalEmployees',
        'totalBookings',
        'availableRooms',
        'totalCustomers',
        'totalCollections',
        'allBookings',
        'totalUsers' // Pass users to view
    ));
}


    public function profile()
    {
        return view('profile');
    }
}
