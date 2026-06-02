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
        $leaves = LeaveRequest::where('user_id', auth()->id())->get();
        return view('dashboard.employee.leaves', compact('leaves'));
    }
}