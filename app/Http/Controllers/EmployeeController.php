<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    // show all employee
    public function index()
    {
        $employees = Employee::with('department', 'user')
            ->withCount('leaveRequests')
            ->get();
        return view('employees.index', compact('employees'));
    }

    // show create form
    public function create()
    {
        $departments = Department::all();
        return view('employees.create', compact('departments'));
    }

    
     //Store new employee
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email', 
            'password' => 'required|min:6',
            'phone' => 'nullable',
            'designation' => 'required',
            'joining_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        //either all data is saved or nothing is saved
        DB::beginTransaction();

        try {

            //Create user
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => 'employee',
            ]);

            // Create employee profile
            Employee::create([
                'user_id' => $user->id,
                'department_id' => $request->department_id,
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'designation' => $request->designation,
                'joining_date' => $request->joining_date,
                'status' => $request->status,            
            ]);

            DB::commit();//save everithing permanently

            return redirect()->route('employees.index')
                ->with('success', 'Employee created successfully');

        } catch (\Exception $e) {

            DB::rollback();//undo all database changes
            return back()->with('error', $e->getMessage());//showa error msg
        }
    }

     //Show single employee
    public function show(string $id)
    {
        $employee = Employee::with('department', 'user', 'leaveRequests')
            ->findOrFail($id);//findOrfail Laravel throws 404 automatically

        return view('employees.show', compact('employee'));
    }

    //Show edit form
    public function edit(string $id)
    {
        $employee = Employee::findOrFail($id);
        $departments = Department::all();
        return view('employees.edit', compact('employee', 'departments'));
    }

    //Update employee
    public function update(Request $request, string $id)
    {
        $employee = Employee::findOrFail($id);
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users,email,' . $employee->user_id, 
            'phone' => 'nullable',
            'designation' => 'required',
            'joining_date' => 'required|date',
            'department_id' => 'required|exists:departments,id',
        ]);

        //either all data is saved or saved nothing
        DB::beginTransaction();
        try {

            // Update employee
            $employee->update([
                'name' => $request->name,
                'email' => $request->email,
                'phone' => $request->phone,
                'designation' => $request->designation,
                'joining_date' => $request->joining_date,
                'department_id' => $request->department_id,
                'status' => $request->status,
            ]);

            // Sync user
            if ($employee->user) {
                $employee->user->update([
                    'name' => $request->name,
                    'email' => $request->email,
                ]);
            }
            //all data save permanently
            DB::commit();
            return redirect()->route('employees.index')
                ->with('success', 'Employee updated successfully');

        } catch (\Exception $e) {

            DB::rollback();//undo all database changes
            return back()->with('error', $e->getMessage());
        }
    }

    // Delete employee
    public function destroy(string $id)
    {
        $employee = Employee::findOrFail($id);
        DB::beginTransaction();

        try {

            if ($employee->user) {
                $employee->user->delete();
            }

            $employee->delete();
            DB::commit();

            return redirect()->route('employees.index')
                ->with('success', 'Employee deleted successfully');

        } catch (\Exception $e) {

            DB::rollback();
            return back()->with('error', $e->getMessage());
        }
    }
}