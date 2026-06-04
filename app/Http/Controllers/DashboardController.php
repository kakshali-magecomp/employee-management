<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\LeaveRequest;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Admin Dashboard
     */
    public function admin()
    {
        $employees = Employee::with('department')->get();
        $totalEmployees = $employees->count();
        $totalDepartments = Department::count();
        $activeEmployees = $employees->activeCount();
        $pendingLeaves = LeaveRequest::where('status','pending')->count();
        $rejectedLeaves = LeaveRequest::where('status', 'rejected')->count();
        $approvedLeaves = LeaveRequest::where('status', 'approved')->count();
        $departmentWiseEmployees = $employees->departmentWise();//this come from employeecollection
        $departmentWiseEmployeess = Employee::selectRaw('department_id, count(*) as total')
        ->groupBy('department_id')
        ->with('department')
        ->get();
        return view('dashboard.admin',compact(//is a PHP function that creates an array from variables.
                'totalEmployees',
                'totalDepartments',
                'activeEmployees',
                'pendingLeaves',
                'approvedLeaves',
                'rejectedLeaves',
                'departmentWiseEmployees',
                'departmentWiseEmployeess'
            )
        );
    }

    /**
     * Manager Dashboard
     */
    public function manager()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $activeEmployees = Employee::where('status','active')->count();
        $pendingLeaves = LeaveRequest::where('status','pending')->count();
        $rejectedLeaves = LeaveRequest::where('status','rejected')->count();

        return view('dashboard.manager',
            compact(
                'totalEmployees',
                'totalDepartments',
                'activeEmployees',
                'pendingLeaves',
                'rejectedLeaves'
            )
        );
    }

    /**
     * Employee Dashboard
     */
    public function employee()
    {
        $employee = auth()->user()->employee;
        $totalleave = LeaveRequest::where('employee_id', $employee->id)->count();
        $pendingCount = LeaveRequest::where('employee_id',$employee->id)->where('status','pending')->count();
        $approvedCount = LeaveRequest::where('employee_id',$employee->id)->where('status','approved')->count();
        $rejectedCount = LeaveRequest::where('employee_id',$employee->id)->where('status','rejected')->count();
        $usedLeaves = LeaveRequest::where('employee_id', $employee->id)->where('status', 'approved')->get()->sum('days');
        $remainingBalance = 24 - $usedLeaves;
        
        return view('dashboard.employee',compact(
                'pendingCount',
                'totalleave',
                'approvedCount',
                'rejectedCount',
                'remainingBalance',
                'usedLeaves'
            )
        );
    }

    /**
     * Employee Leave History
     */
    public function myLeaves()
    {
        $employee = auth()->user()->employee;
        $leaves = LeaveRequest::where('employee_id',$employee->id)->get();
        $pendingCount = $leaves->where('status', 'pending')->count();
        $approvedCount = $leaves->where('status', 'approved')->count();
        $rejectedCount = $leaves->where('status', 'rejected')->count();
        // $leaves = LeaveRequest::where('employee_id', $employee->id)->get();

        return view('dashboard.employee.leaves',compact(
                'leaves',
                'pendingCount',
                'approvedCount',
                'rejectedCount'
            )
        );
    }
}