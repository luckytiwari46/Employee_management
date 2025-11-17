<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Qualification;
use App\Models\Experience;
use App\Models\Address;

class DashboardController extends Controller
{
    // user-dashbord  (show login emp details like qualification , experiences, addresses)
    public function userDashboard()
    {
        // Get logged-in employee ID from session
        $id = session('employee_id');

        if (!$id) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        // fetch user details with all  related data
        $user = Employee::with(['qualifications', 'experiences', 'addresses'])->findOrFail($id);

        return view('user_dashboard', compact('user'));
    }

    
    // admin_dashbord show list of all emp data 
    public function adminDashboard()
    {
        // Load all employees except admins
        $employees = Employee::with(['qualifications', 'experiences', 'addresses'])
            ->where('is_admin', false)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin_dashboard', compact('employees'));
    }

    
    // for admin  emp details view  show details of a single emoloyee with relation with other table 
    public function showEmployee($id)
    {
        $employee = Employee::with(['qualifications', 'experiences', 'addresses'])->findOrFail($id);
        return view('employee_details', compact('employee'));
    }



    //  add qualification after login
    public function addQualification(Request $request)
    {
        $request->validate([
            'degree' => 'required|string|max:255',
            'institute' => 'required|string|max:255',
        ]);

        $employeeId = session('employee_id');

        Qualification::create([
            'employee_id' => $employeeId,
            'degree' => $request->degree,
            'institute' => $request->institute,
        ]);

        return back()->with('success', 'Qualification added successfully!');
    }

    
    //add experience for log in employee
    public function addExperience(Request $request)
    {
        $request->validate([
            'company_name' => 'required|string|max:255',
            'role' => 'required|string|max:255',
            'years' => 'nullable|integer|min:0',
        ]);

        $employeeId = session('employee_id');
        if (!$employeeId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        Experience::create([
            'employee_id' => $employeeId,
            'company_name' => $request->company_name,
            'role' => $request->role,
            'years' => $request->years ?? 0,
        ]);

        return back()->with('success', 'Experience added successfully!');
    }

    //ADD ADDRESS (it is optional, for log-in employee)
    
    public function addAddress(Request $request)
    {
        $request->validate([
            'line1' => 'required|string|max:255',
            'line2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'state' => 'required|string|max:100',
        ]);

        $employeeId = session('employee_id');
        if (!$employeeId) {
            return redirect('/login')->with('error', 'Please log in first.');
        }

        Address::create([
            'employee_id' => $employeeId,
            'line1' => $request->line1,
            'line2' => $request->line2,
            'city' => $request->city,
            'state' => $request->state,
        ]);

        return back()->with('success', 'Address added successfully!');
    }
}
