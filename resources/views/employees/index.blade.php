@php
$authUser = auth()->user();
@endphp

@extends('layouts.app')

@section('title', 'Employees')

@section('content')

<div class="flex justify-between items-center mb-6">

<h1 class="text-3xl font-bold text-gray-800">
    Employee Management
</h1>

@if($authUser->role != 'manager')
    <a href="{{ route('employees.create') }}"
       class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow transition">
        + Add Employee
    </a>
@endif


</div>

@if(session('success')) <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">
{{ session('success') }} </div>
@endif

<div class="bg-white shadow-lg rounded-lg overflow-hidden">


<div class="px-6 py-4 border-b">
    <h2 class="text-lg font-semibold text-gray-700">
        Employee List
    </h2>
</div>

<div class="overflow-x-auto">

    <table class="min-w-full divide-y divide-gray-200">

        <thead class="bg-gray-100">
            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                    Name
                </th>

                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                    Email
                </th>

                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                    Department
                </th>

                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                    Designation
                </th>

                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                    Total Leaves
                </th>

                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                    Status
                </th>

                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                    Actions
                </th>
            </tr>
        </thead>

        <tbody class="divide-y divide-gray-100">

            @forelse($employees as $employee)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $employee->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->email }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->department->name ?? '-' }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $employee->designation }}
                    </td>


                    <td class="px-6 py-4 text-center">
                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-medium">
                            {{ $employee->leave_requests_count }}
                        </span>
                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($employee->status == 'active')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                Active
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                                Inactive
                            </span>
                        @endif

                    </td>

                    <!-- edit/delete button -->
                    <td class="px-6 py-4 text-center whitespace-nowrap">
                    <a href="{{ route('employees.edit', $employee->id) }}" class="inline-flex items-center justify-center w-8 h-8 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full shadow-sm" title="Edit">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L12 15l-4 1 1-4 9.586-9.586z"/>
                        </svg>
                    </a>

                    @if($authUser->role != 'manager')
                    <form action="{{ route('employees.destroy', $employee->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Delete employee?')" class="inline-flex items-center justify-center w-8 h-8 bg-red-600 hover:bg-red-700 text-white rounded-full shadow-sm ml-2" title="Delete">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7L5 7M10 11V17M14 11V17M6 7L7 19A2 2 0 009 21H15A2 2 0 0017 19L18 7M9 7V4A1 1 0 0110 3H14A1 1 0 0115 4V7"/>
                        </svg>
                    </button>
                    </form>
                    @endif
                    </td>
                </tr>
                
            @empty

                <tr>
                    <td colspan="6" class="text-center py-8 text-gray-500">
                        No employees found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>


</div>

@endsection
