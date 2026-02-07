<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function register()
    {
        return view('auth.register');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users',
            'password' => 'required|confirmed|min:6',
            'phone_number' => 'required',
            'address' => 'required',
            'profile' => 'required|image|mimes:jpg,png,jpeg|max:2048',
            'role' => 'nullable|string',
        ]);

        // move uploaded profile to assets/upload/users/profile/
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time() . '_' . $file->getClientOriginalName();
            $destinationPath = public_path('assets/upload/users/profile/');
            $file->move($destinationPath, $filename);
            $profilePath = 'assets/upload/users/profile/' . $filename;
        } else {
            $profilePath = null;
        }

        // sanitize role: only 'admin' or 'user', default 'user'
        $roleInput = strtolower($request->input('role', 'user'));
        if ($roleInput !== 'admin' && $roleInput !== 'user') {
            $roleInput = 'user';
        }

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $roleInput,
            'phone_number' => $request->phone_number,
            'address' => $request->address,
            'profile' => $profilePath,
        ]);

        // auto login
        Auth::login($user);

        return redirect()->route('login')->with('success', 'Account created! Role: '.$roleInput);
    }
}
