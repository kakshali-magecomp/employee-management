<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use App\Models\Employee;
use Illuminate\Http\Request;

class LeaveRequestController extends Controller
{
    public function generateReason(Request $request)
    {
        $prompt = $request->prompt;

        $response = "I would like to request leave due to {$prompt}. I will ensure all pending responsibilities are completed before my absence.";

        return response()->json([
            'reason' => $response
        ]);
    }
    //Show all leave requests
    public function index()
    {
        $leaves = LeaveRequest::with('employee')->latest()->get();//order by newest first
        return view('leave_requests.index', compact('leaves'));//is a PHP function that creates an array from variables.
    }

    
    //Show create leave form (employee)
    public function create()
    {
        return view('leave_requests.create');
    }


    //Store new leave request (employee)
    public function store(Request $request)
    {
        $request->validate([
            'from_date' => 'required|date',
            'to_date' => 'required|date|after_or_equal:from_date',
            'reason' => 'required|string',
        ]);

        $employee = auth()->user()->employee;

        LeaveRequest::create([
            'employee_id' => $employee->id,
            'from_date' => $request->from_date,
            'to_date' => $request->to_date,
            'reason' => $request->reason,
            'status' => 'pending',
        ]);

        return redirect()->route('dashboard.employee')
            ->with('success', 'Leave request submitted successfully');
    }

    // Show single leave request
    public function show(string $id)
    {
        $leave = LeaveRequest::with('employee')->findOrFail($id);
        return view('leave_requests.show', compact('leave'));//is a PHP function that creates an array from variables.
    }

    // Edit leave request (optional - usually admin use)
    public function edit(string $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        return view('leave_requests.edit', compact('leave'));
    }

    
    //Update leave request (admin/manager)
    public function update(Request $request, string $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $request->validate([
            'status' => 'required|in:pending,approved,rejected',
        ]);

        $leave->update([
            'status' => $request->status,
        ]);

        return redirect()->route('leave_requests.index')
            ->with('success', 'Leave request updated successfully');
    }


    //Delete leave request
    public function destroy(string $id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->delete();

        return redirect()->route('leave_requests.index')
            ->with('success', 'Leave request deleted successfully');
    }

    //Approve leave (custom action)
    public function approve($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'approved']);
        return back()->with('success', 'Leave approved');
    }

    
    //Reject leave (custom action)
    public function reject($id)
    {
        $leave = LeaveRequest::findOrFail($id);
        $leave->update(['status' => 'rejected']);
        return back()->with('success', 'Leave rejected');
    }
    public function myLeaves()
    {
        $leaves = LeaveRequest::where('employee_id', auth()->user()->employee->id)->get();
        //pendinf leave count
        $pendingCount = $leaves->where('status', 'pending')->count();
        $approvedCount = $leaves->where('status', 'approved')->count();
        $rejectedCount = $leaves->where('status', 'rejected')->count();
        return view('dashboard.employee.leaves', compact('leaves', 'pendingCount', 'approvedCount', 'rejectedCount'));
    }                                                   
    
}