@extends('layouts.app')

@section('title', 'Leave Requests')

@section('content')



<table class="w-full bg-white shadow rounded">
    <thead class="bg-gray-200">
        <tr>
            <th>Employee</th>
            <th>From</th>
            <th>To</th>
            <th>Status</th>
            <th>Reason</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($leaves as $leave)
        <tr class="border-b">
            <td class="p-2">{{ $leave->employee->name }}</td>
            <td>{{ $leave->from_date }}</td>
            <td>{{ $leave->to_date }}</td>
            <td>{{ $leave->status }}</td>
            <td>{{ $leave->reason }}</td>
            <td>
                <a href="/leave/{{ $leave->id }}/approve" class="text-green-600">Approve</a>
                |
                <a href="/leave/{{ $leave->id }}/reject" class="text-red-600">Reject</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

@endsection