<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ResetPasswordController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\RoomsController;
use App\Http\Controllers\UserManagementController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\Frontend\HomeController as FrontHome;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/
/* -------- FRONTEND WEBSITE -------- */



Route::get('/', function () {
    return view('homef', [
        'name' => 'Laravel User Interface',
        'course' => 'BELTEI University',
        'prices' => [
            'Basic' => '$10/month',
            'Standard' => '$20/month',
            'Premium' => '$30/month'
        ]
    ]);
})->name('homef');

Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');
Route::get('/about', fn () => view('about'))->name('about');
Route::get('/project', fn () => view('project'))->name('project');
Route::get('/reports', fn () => view('reports'))->name('reports');

/**
 * JOB LIST
 */
Route::get('/job', function () {

    $jobs = [
        [
            'id' => 1,
            'employee' => 'dara',
            'positions' => 'Developer',
            'salary' => '$300',
            'location' => 'Phnom Penh',
        ],
        [
            'id' => 2,
            'employee' => 'dararo',
            'positions' => 'IT',
            'salary' => '$400',
            'location' => 'Phnom Penh',
        ],
        [
            'id' => 3,
            'employee' => 'daraba',
            'positions' => 'Sale',
            'salary' => '$500',
            'location' => 'Phnom Penh',
        ],
    ];

    return view('job-detail', compact('jobs'));
})->name('job.index');

// ----------------------------- authentication -----------------------------//
Route::get('/login', function () {
    return view('auth.login');
});

Route::group(['middleware'=>'auth'],function()
{
    Route::get('home',function()
    {
        return view('home');
    });
    Route::get('home',function()
    {
        return view('home');
    });
});

Auth::routes();

// -----------------------------login----------------------------------------//
Route::controller(LoginController::class)->group(function () {
    Route::get('/login', 'login')->name('login');
    Route::post('/login', 'authenticate');
    Route::get('/logout', 'logout')->name('logout');
});

// ------------------------------ register ---------------------------------//
Route::controller(RegisterController::class)->group(function () {
    Route::get('/register', 'register')->name('register.');
    Route::post('/register', 'storeUser')->name('register.store');
    
});
Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
// ----------------------------- forget password ----------------------------//
Route::controller(ForgotPasswordController::class)->group(function () {
    Route::get('forget-password', 'getEmail')->name('forget-password');
    Route::post('forget-password', 'postEmail')->name('forget-password');
});

// ----------------------------- reset password -----------------------------//
Route::controller(ResetPasswordController::class)->group(function () {
    Route::get('reset-password/{token}', 'getPassword');
    Route::post('reset-password', 'updatePassword');
});
// ----------------------------- main dashboard ------------------------------//
Route::middleware(['auth'])->group(function () {

Route::controller(HomeController::class)->group(function () {
    Route::get('/home', 'index')->name('home');
    Route::get('/profile', 'profile')->name('profile');
});
// ----------------------------- booking -----------------------------//
  Route::controller(BookingController::class)->group(function () {
    Route::get('form/allbooking', 'allbooking')->name('form/allbooking');
    Route::get('form/booking/edit/{bkg_id}', 'bookingEdit')->name('form/booking/edit');
    Route::get('form/booking/add', 'bookingAdd')->name('form/booking/add');
    Route::post('form/booking/save', 'saveRecord')->name('form/booking/save');
    Route::post('form/booking/update', 'updateRecord')->name('form/booking/update');
    Route::post('form/booking/delete', 'deleteRecord')->name('form/booking/delete');
});

// ---------------------------- customers --------------------------//
  Route::controller(CustomerController::class)->group(function () {
     Route::get('form/allcustomers/page', 'allCustomers')->name('form/allcustomers/page');
     Route::get('form/addcustomer/page', 'addCustomer')->name('form/addcustomer/page');
     Route::post('form/addcustomer/save', 'saveCustomer')->name('form/addcustomer/save');
     Route::get('form/customer/edit/{bkg_customer_id}', 'editCustomer')->name('form/customer/edit');
     Route::post('form/customer/update', 'updateCustomer')->name('form/customer/update');
     Route::post('form/customer/delete', 'deleteCustomer')->name('form/customer/delete');
     Route::get('customer/{id}', 'show')->name('customer.show');
}); 

// ----------------------------- rooms -----------------------------//
    Route::controller(RoomsController::class)->group(function () {
      Route::get('form/allrooms/page', 'allrooms')->name('form/allrooms/page');
      Route::get('form/addroom/page', 'addRoom')->name('form/addroom/page');
      Route::get('form/room/edit/{bkg_room_id}', 'editRoom')->name('form/room/edit');
      Route::post('form/room/save', 'saveRecordRoom')->name('form/room/save');
      Route::post('form/room/delete', 'deleteRecord')->name('form/room/delete');
      Route::post('form/room/update', 'updateRecord')->name('form/room/update');
      Route::get('room/{id}', 'show')->name('room.show');
});

// ----------------------- user management -------------------------//
   Route::controller(UserManagementController::class)->group(function () {
      Route::get('/users/list/page','userList')->name('users/list/page');
      Route::get('/users/add/new',  'userAddNew')->name('users/add/new');
      Route::post('/users/store',  'userStore')->name('users/store');
      Route::get('/users/add/edit/{user_id}', 'userView')->name('users/add/edit');
      Route::post('/users/update', 'userUpdate')->name('users/update');
      Route::get('/users/delete/{user_id}', 'userDelete')->name('users/delete');
});

// ----------------------------- employee -----------------------------//
   Route::controller(EmployeeController::class)->group(function () {
    Route::get('form/emplyee/list', 'employeesList')->name('form/emplyee/list');
    Route::get('form/employee/add', 'employeesAdd')->name('form/employee/add');
    Route::get('form/leaves/page', 'leavesPage')->name('form/leaves/page');
    Route::get('employee/{id}', 'show')->name('employee.show');
  });

    // ================= EMPLOYEE =================
    Route::controller(EmployeeController::class)->group(function () {
        Route::get('form/employee/list', 'index')->name('employee.index');
        Route::get('form/employee/create', 'create')->name('employee.create');
        Route::post('form/employee/store', 'store')->name('employee.store');
        Route::get('form/employee/edit/{id}', 'edit')->name('employee.edit');
        Route::get('/employees/{id}',  'show')->name('employee.show');
        Route::put('form/employee/update/{id}', 'update')->name('employee.update');
        Route::get('form/employee/delete/{id}', 'destroy')->name('employee.delete');
    });
    // ================= LEAVE =================
  Route::controller(LeaveController::class)->group(function () {
    Route::get('form/leaves/list', 'index')->name('leave.index');        // LIST
    Route::get('form/leaves/create', 'create')->name('leave.create');    // SHOW FORM
    Route::post('form/leaves/store', 'store')->name('leave.store');      // SAVE FORM
    Route::get('form/leaves/edit/{id}', 'edit')->name('leave.edit');     // EDIT FORM
    Route::put('form/leaves/update/{id}', 'update')->name('leave.update'); // UPDATE
    Route::get('form/leaves/delete/{id}', 'destroy')->name('leave.delete'); // DELETE
});
   Route::controller(PaymentController::class)->group(function () {
     Route::get('/payments', 'index')->name('payments.index');
     Route::get('/payments/create/{invoiceId?}',  'create')->name('payments.create');
     Route::get('/payments/booking/{bookingId}/create', 'create')->name('payments.create-from-booking');
     Route::post('/payments/store', 'store')->name('payments.store');
     Route::get('/payments/success/{paymentId}', 'success')->name('payments.success');
     Route::get('/payments/{paymentId}',  'show')->name('payments.show');
     Route::get('/payments/edit/{paymentId}', 'edit')->name('payments.edit');
     Route::put('/payments/update/{paymentId}','update')->name('payments.update');
     Route::delete('/payments/delete/{paymentId}',  'destroy')->name('payments.destroy');

});
});