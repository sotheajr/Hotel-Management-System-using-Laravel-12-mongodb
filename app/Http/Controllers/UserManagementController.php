<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserManagementController extends Controller
{
    // Show all users
    public function userList()
{
    $users = User::all()->map(function ($user) {
        $user->user_id = (string)$user->_id;

        $user->profile_url = $user->profile
            ? asset($user->profile)
            : asset('assets/upload/users/profile/default.png');

        return $user;
    });

    // users សម្រាប់ notification (role = user)
    $notifyUsers = $users->where('role', 'user');

    return view('usermanagement.listuser', compact('users', 'notifyUsers'));
}


    // Show add new user form
    public function userAddNew()
    {
        return view('usermanagement.adduser');
    }

    // Store new user
    public function userStore(Request $request)
    {
        $request->validate([
            'name'         => 'required|string|max:255',
            'email'        => 'required|email|unique:users',
            'password'     => 'required|min:6|confirmed',
            'role'         => 'nullable|string',
            'phone_number' => 'required',
            'address'      => 'required',
            'profile'      => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $profilePath = null;
        if($request->hasFile('profile')){
            $fileName = time().'_'.$request->file('profile')->getClientOriginalName();
            $request->file('profile')->move(public_path('assets/upload/users/profile/'), $fileName);
            $profilePath = 'assets/upload/users/profile/'.$fileName;
        }

        $role = strtolower($request->role) === 'admin' ? 'admin' : 'user';

        User::create([
            'name'         => $request->name,
            'email'        => $request->email,
            'password'     => bcrypt($request->password),
            'role'         => $role,
            'phone_number' => $request->phone_number,
            'address'      => $request->address,
            'profile'      => $profilePath,
        ]);

        return redirect()->route('users/list/page')->with('success', 'User added successfully!');
    }

    // Show edit form
    public function userView($user_id)
    {
        $user = User::find($user_id);
        if (!$user) {
            return redirect()->route('users/list/page')->with('error', 'User not found');
        }
        return view('usermanagement.edituser', compact('user'));
    }

    // Update user
    public function userUpdate(Request $request)
    {
        $request->validate([
            'user_id' => 'required',
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'phone_number' => 'required',
            'role_name' => 'nullable|string',
            'password' => 'nullable|confirmed|min:6',
            'profile' => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
        ]);

        $user = User::find($request->user_id);
        if(!$user){
            return redirect()->route('users/list/page')->with('error','User not found');
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone_number = $request->phone_number;
        $user->role = strtolower($request->role_name) === 'admin' ? 'admin' : 'user';

        if($request->password){
            $user->password = bcrypt($request->password);
        }

        if($request->hasFile('profile')){
            $fileName = time().'_'.$request->file('profile')->getClientOriginalName();
            $request->file('profile')->move(public_path('assets/upload/users/profile/'), $fileName);
            $user->profile = 'assets/upload/users/profile/'.$fileName;
        }

        $user->save();

        return redirect()->route('users/list/page')->with('success','User updated successfully!');
    }

    // Delete user
    public function userDelete($user_id)
    {
        $user = User::find($user_id);
        if ($user) {
            $user->delete();
        }

        return redirect()->route('users/list/page')->with('success', 'User deleted successfully!');
    }
}
