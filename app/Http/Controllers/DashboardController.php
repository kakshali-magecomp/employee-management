<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\Department;
use App\Models\LeaveRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Dashboard home page
     */
    public function index()
    {
        // Basic counts
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();

        // Active employees using scope
        $activeEmployees = Employee::active()->count();

        //  Leave stats
        $pendingLeaves = LeaveRequest::pending()->count();
        $approvedLeaves = LeaveRequest::approved()->count();
        $rejectedLeaves = LeaveRequest::rejected()->count();

        // Department-wise employee count
        $departmentWiseEmployees = Department::withCount('employees')->get();

        return view('dashboard', compact(
            'totalEmployees',
            'totalDepartments',
            'activeEmployees',
            'pendingLeaves',
            'approvedLeaves',
            'rejectedLeaves',
            'departmentWiseEmployees'
        ));
    }
    public function employee()
    {
        $employeeId = auth()->user()->employee->id;
        $pendingCount = LeaveRequest::where('employee_id', $employeeId)->where('status', 'pending')->count();
        $rejectedCount = LeaveRequest::where('employee_id', $employeeId)->where('status', 'rejected')->count();
        $approvedCount = LeaveRequest::where('employee_id', $employeeId)->where('status', 'approved')->count();
        return view('dashboard.employee', compact('pendingCount', 'rejectedCount', 'approvedCount'));
        // return view('dashboard.employee');
    }
    public function employeeHome()
    {
        return view('dashboard.employee');
    }
    public function manager()
    {
        $pendingLeaves = LeaveRequest::pending()->count();
        $rejectedLeaves = LeaveRequest::rejected()->count();
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $activeEmployees = Employee::active()->count();
        return view('dashboard.manager', compact('pendingLeaves', 'rejectedLeaves', 'totalEmployees', 'totalDepartments', 'activeEmployees'));
    }
    public function admin()
    {
        $totalEmployees = Employee::count();
        $totalDepartments = Department::count();
        $pendingLeaves = LeaveRequest::pending()->count();
        return view('dashboard.admin', compact('totalEmployees', 'totalDepartments', 'pendingLeaves'));
    }
    public function myLeaves()
    {
        $employeeId = auth()->user()->employee->id;
        $leaves = LeaveRequest::where('employee_id', $employeeId)->get();
        $pendingCount = $leaves->where('status', 'pending')->count();
        $approvedCount = $leaves->where('status', 'approved')->count();
        $rejectedCount = $leaves->where('status', 'rejected')->count();

        return view('dashboard.employee.leaves', compact(
            'leaves',
            'pendingCount',
            'approvedCount',
            'rejectedCount'
        ));
    }
}