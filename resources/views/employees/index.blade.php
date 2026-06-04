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

                    <td class="px-6 py-4 text-center">

                        <a href="{{ route('employees.edit', $employee->id) }}"
                           class="inline-block bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded mr-2 transition">
                            Edit
                        </a>

                        @if($authUser->role != 'manager')

                            <form action="{{ route('employees.destroy', $employee->id) }}"
                                  method="POST"
                                  class="inline">

                                @csrf
                                @method('DELETE')

                                <button
                                    onclick="return confirm('Delete employee?')"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded transition">
                                    Delete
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
