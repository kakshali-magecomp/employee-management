@extends('layouts.app')

@section('title', 'Departments')

@section('content')

<a href="/departments/create" class="bg-blue-600 text-white px-4 py-2 rounded mb-4 inline-block">
    + Add Department
</a>

<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-2">Name</th>
            <th>Employees</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($departments as $dept)
        <tr class="border-b">
            <td class="p-2">{{ $dept->name }}</td>
            <td>{{ $dept->employees_count }}</td>
            <td>
                <a href="/departments/{{ $dept->id }}/edit" class="text-blue-600">Edit</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection