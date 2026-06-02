<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    /**
     * Show all departments
     */
    public function index()
    {
        $departments = Department::withCount('employees')->get();

        return view('departments.index', compact('departments'));
    }

    /**
     * Show create form
     */
    public function create()
    {
        return view('departments.create');
    }

    /**
     * Store new department
     */
    public function store(Request $request)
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

    /**
     * Show single department
     */
    public function show(string $id)
    {
        $department = Department::with('employees')->findOrFail($id);

        return view('departments.show', compact('department'));
    }

    /**
     * Show edit form
     */
    public function edit(string $id)
    {
        $department = Department::findOrFail($id);

        return view('departments.edit', compact('department'));
    }

    /**
     * Update department
     */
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

    /**
     * Delete department
     */
    public function destroy(string $id)
    {
        $department = Department::findOrFail($id);
        $department->delete();

        return redirect()->route('departments.index')
            ->with('success', 'Department deleted successfully');
    }
}