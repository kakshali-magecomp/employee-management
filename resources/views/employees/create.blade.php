@extends('layouts.app')

@section('title', 'Add Employee')

@section('content')

<form action="/employees" method="POST" class="bg-white p-6 rounded shadow space-y-4">
@csrf

<input type="text" name="name" placeholder="Name"
       class="w-full border p-2 rounded" required>

<input type="email" name="email" placeholder="Email"
       class="w-full border p-2 rounded" required>

<input type="password" name="password" placeholder="Password"
       class="w-full border p-2 rounded" required>

<input type="text" name="phone" placeholder="Phone"
       class="w-full border p-2 rounded">

<input type="text" name="designation" placeholder="Designation"
       class="w-full border p-2 rounded">

<input type="date" name="joining_date"
       class="w-full border p-2 rounded">

<!-- Department -->
<select name="department_id" class="w-full border p-2 rounded" required>
    <option value="">Select Department</option>

    @foreach($departments as $dept)
        <option value="{{ $dept->id }}">
            {{ $dept->name }}
        </option>
    @endforeach

</select>

<!-- status -->
<select name="status" class="w-full border p-2 rounded" required>
    <option value="active">Active</option>
    <option value="inactive">Inactive</option>
</select>

<button class="bg-blue-600 text-white px-4 py-2 rounded">
    Save Employee
</button>

</form>

@endsection