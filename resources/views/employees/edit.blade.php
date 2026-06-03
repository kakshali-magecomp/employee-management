@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')

<form action="/employees/{{ $employee->id }}" method="POST"
      class="bg-white p-6 rounded shadow space-y-4">

@csrf
@method('PUT')

<input type="text" name="name"
       value="{{ $employee->name }}"
       class="w-full border p-2 rounded" required>

<input type="email" name="email"
       value="{{ $employee->email }}"
       class="w-full border p-2 rounded" required>

<input type="text" name="phone"
       value="{{ $employee->phone }}"
       class="w-full border p-2 rounded">

<input type="text" name="designation"
       value="{{ $employee->designation }}"
       class="w-full border p-2 rounded">

<input type="date" name="joining_date"
       value="{{ $employee->joining_date }}"
       class="w-full border p-2 rounded">

<!-- Department -->
<select name="department_id" class="w-full border p-2 rounded">

    @foreach($departments as $dept)
        <option value="{{ $dept->id }}"
            {{ $employee->department_id == $dept->id ? 'selected' : '' }}>
            {{ $dept->name }}
        </option>
    @endforeach

</select>

<!-- status -->
<select name="status" class="w-full border p-2 rounded" required>
    <option value="active" {{ $employee->status == 'active' ? 'selected' : '' }}>Active</option>
    <option value="inactive" {{ $employee->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
</select>

<button class="bg-green-600 text-white px-4 py-2 rounded">
    Update Employee
</button>

</form>

@endsection