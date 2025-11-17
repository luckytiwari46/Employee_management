<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Qualification;
use App\Models\Experience;
use App\Models\Address;
use Illuminate\Support\Facades\Hash;

class EmpController extends Controller
{
    //emp registration form
    public function create()
    {
        return view('emp_registration');
    }

    // emp record 
    public function store(Request $request)
    {
        // Validation
        $request->validate([
            'name' => 'required|string|max:100',
            'dob' => 'required|date',
            'email' => 'required|email|unique:employees,email',
            'password' => 'required|min:6|confirmed',
            'profile_pic' => 'nullable|image|max:2048'
        ]);

        // save employee info
        $employee = new Employee();
        $employee->name = $request->name;
        $employee->dob = $request->dob;
        $employee->email = $request->email;
        $employee->password = Hash::make($request->password);
        $employee->is_admin = $request->has('is_admin') ? true : false;

        // Upload profile picture if exists
        if ($request->hasFile('profile_pic')) {
            $employee->profile_pic = $request->file('profile_pic')->store('profiles', 'public');
        }

        $employee->save();

        // Save Qualifications
        if ($request->has('qualifications')) {
            foreach ($request->qualifications as $q) {
                Qualification::create([
                    'employee_id' => $employee->id,
                    'degree' => $q['degree'],
                    'institute' => $q['institute']
                ]);
            }
        }

        // Save Experiences
        if ($request->has('experience')) {
        foreach ($request->experience as $e) {
            // Check if company and role are set to prevent SQL error
                if (!empty($e['company']) && !empty($e['role'])) {
                    Experience::create([
                        'employee_id' => $employee->id,
                        'company' => $e['company'],
                        'role' => $e['role']
                    ]);
                }
            }
        }

        // Save Permanent Address
        if ($request->has('permanent')) {
            Address::create([
                'employee_id' => $employee->id,
                'type' => 'permanent',
                'line1' => $request->permanent['line1'],
                'line2' => $request->permanent['line2'],
                'city' => $request->permanent['city'],
                'state' => $request->permanent['state']
            ]);
        }

        // Save Current Address
        if ($request->has('current')) {
            Address::create([
                'employee_id' => $employee->id,
                'type' => 'current',
                'line1' => $request->current['line1'],
                'line2' => $request->current['line2'],
                'city' => $request->current['city'],
                'state' => $request->current['state']
            ]);
        }

        return redirect()->back()->with('success', 'Employee Registered Successfully!');
    }

    // show  all employees for admin  it (Optional) 
    public function index()
    {
        $employees = Employee::with(['qualifications', 'experiences', 'addresses'])->get();
        return view('employee_list', compact('employees'));
    }
}
