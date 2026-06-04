@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<!-- Header -->

<div class="flex justify-between items-center mb-6">


<div>
    <h1 class="text-3xl font-bold text-gray-800">
        Departments
    </h1>
    <p class="text-gray-500 mt-1">
        Manage all departments in your organization
    </p>
</div>

<a href="{{ route('departments.create') }}"
   class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition duration-200">
    + Add Department
</a>


</div>

<!-- Success Message -->

@if(session('success')) <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded-lg mb-6">
{{ session('success') }} </div>
@endif

<!-- Summary Card -->

<div class="bg-white rounded-lg shadow p-5 mb-6">
    <h2 class="text-lg font-semibold text-gray-700">
        Total Departments
    </h2>


<p class="text-4xl font-bold text-blue-600 mt-2">
    {{ $departments->count() }}
</p>


</div>

<!-- Department Table -->

<div class="bg-white rounded-lg shadow-lg overflow-hidden">


<div class="px-6 py-4 border-b">
    <h2 class="text-lg font-semibold text-gray-700">
        Department List
    </h2>
</div>

<div class="overflow-x-auto">

    <table class="min-w-full">

        <thead class="bg-gray-100">

            <tr>
                <th class="px-6 py-3 text-left text-sm font-semibold text-gray-700">
                    Department Name
                </th>

                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                    Employees
                </th>

                <th class="px-6 py-3 text-center text-sm font-semibold text-gray-700">
                    Actions
                </th>
            </tr>

        </thead>

        <tbody>

            @forelse($departments as $dept)

                <tr class="border-b hover:bg-gray-50 transition">

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $dept->name }}
                    </td>

                    <td class="px-6 py-4 text-center">

                        <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                            {{ $dept->employees_count }} Employees
                        </span>

                    </td>

                    <td class="px-6 py-4 text-center whitespace-nowrap">

                        <!-- Edit -->
                        <a href="{{ route('departments.edit', $dept->id) }}" class="inline-flex items-center justify-center w-8 h-8 bg-yellow-500 hover:bg-yellow-600 text-white rounded-full shadow-sm" title="Edit Department">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L12 15l-4 1 1-4 9.586-9.586z"/>
                        </svg>
                        </a>

                        <!-- Delete -->
                        <form action="{{ route('departments.destroy', $dept->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button onclick="return confirm('Delete this department?')" class="inline-flex items-center justify-center w-8 h-8 bg-red-600 hover:bg-red-700 text-white rounded-full shadow-sm ml-2" title="Delete Department">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7H5m5 4v6m4-6v6m-7-10h10l-1 12a2 2 0 01-2 2H9a2 2 0 01-2-2L6 7zm3-3h6a1 1 0 011 1v2H8V5a1 1 0 011-1z"/>
                        </svg>
                        </button>
                        </form>
                    </td>
                </tr>

            @empty

                <tr>
                    <td colspan="3" class="text-center py-10 text-gray-500">
                        No departments found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>


</div>

@endsection
