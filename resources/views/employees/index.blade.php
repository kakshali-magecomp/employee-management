@php
    $authUser = auth()->user();
@endphp
@extends('layouts.app')

@section('title', 'Employees')

@section('content')
<!-- if auther is manager then disable add employee button -->
@if($authUser->role != 'manager')
<a href="/employees/create"
   class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Add Employee
</a>
@endif

@if(session('success'))
    <div class="bg-green-100 text-green-600 p-2 mb-4 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white shadow rounded overflow-x-auto">

<table class="w-full">

    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Name</th>
            <th>Email</th>
            <th>Department</th>
            <th>Designation</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($employees as $employee)
        <tr class="border-b">

            <td class="p-2">{{ $employee->name }}</td>
            <td>{{ $employee->email }}</td>
            <td>{{ $employee->department->name ?? '-' }}</td>
            <td>{{ $employee->designation }}</td>

            <td>
                <span class="px-2 py-1 text-white rounded
                    {{ $employee->status == 'active' ? 'bg-green-500' : 'bg-red-500' }}">
                    {{ $employee->status }}
                </span>
            </td>

            <td class="p-2 space-x-2">

                <a href="/employees/{{ $employee->id }}/edit"
                   class="text-blue-600">Edit</a>
                <!-- //if auther is manager then disable delete button -->
                @if($authUser->role != 'manager')
                <form action="/employees/{{ $employee->id }}"
                      method="POST"
                      class="inline">
                    @csrf
                    @method('DELETE')

                    <button class="text-red-600"
                            onclick="return confirm('Delete employee?')">
                        Delete
                    </button>
                </form>
                @endif
            </td>

        </tr>
        @endforeach
    </tbody>

</table>

</div>

@endsection