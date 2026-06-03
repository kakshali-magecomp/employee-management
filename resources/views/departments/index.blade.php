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

                    <td class="px-6 py-4 text-center">

                        <a href="{{ route('departments.edit', $dept->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded mr-2">
                            Edit
                        </a>

                        <form action="{{ route('departments.destroy', $dept->id) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                onclick="return confirm('Delete this department?')"
                                class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded">
                                Delete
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
