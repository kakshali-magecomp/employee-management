<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    //show all department
    public function index()
    {
        $departments = Department::withCount('employees')->get();
        return view('departments.index', compact('departments'));
    }

    //show create form
    public function create()
    {
        return view('departments.create');
    }

    //store new department
    public function store(Request $request)//coming from HTML form
    {
        $request->validate([
            'name' => 'required|unique:departments,name',
            'description' => 'nullable|string',
        ]);

        Department::create([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department created successfully');
    }

    //show single department
    public function show(string $id)
    {
        $department = Department::with('employees')->findOrFail($id);
        return view('departments.show', compact('department'));
    }

    //show edit form
    public function edit(string $id)
    {
        $department = Department::findOrFail($id);
        return view('departments.edit', compact('department'));
    }

    //update department
    public function update(Request $request, string $id)
    {
        $department = Department::findOrFail($id); 
        $request->validate([
            'name' => 'required|unique:departments,name,' . $id,
            'description' => 'nullable|string',
        ]);

        $department->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        return redirect()->route('departments.index')
            ->with('success', 'Department updated successfully');
    }

        //delete department
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully');
    }
}