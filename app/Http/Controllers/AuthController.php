<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    //got to login page 
    public function showLogin()
    {
        return view('login');
    }

    // Manage login request here 
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $employee = Employee::where('email', $request->email)->first();

        if ($employee && Hash::check($request->password, $employee->password)) {
            // Store session //set sesstion
            session([
                'employee_id' => $employee->id,
                'is_admin' => $employee->is_admin,
            ]);

            if ($employee->is_admin) {
                return redirect('/admin/dashboard');
            } else {
                return redirect('/user/dashboard');
            }
        }

        return back()->with('error', 'Invalid email or password.');
    }

    //  Logout  code here
     public function logout()
    {
        session()->flush();
        return redirect('/login')->with('success', 'Logged out successfully!');
    }
}
