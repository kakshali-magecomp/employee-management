@extends('layouts.app')

@section('title', 'Leave Requests')

@section('content')

<div class="flex justify-between items-center mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Leave Requests
        </h1>

        <p class="text-gray-500">
            Manage employee leave applications
        </p>
    </div>

</div>

@if(session('success'))
    <div class="bg-green-100 border border-green-300 text-green-700 px-4 py-3 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="bg-white rounded-xl shadow-lg overflow-hidden">

    <div class="px-6 py-4 border-b bg-gray-50">
        <h2 class="text-lg font-semibold text-gray-700">
            Leave Request List
        </h2>
    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        Employee
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        From Date
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        To Date
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                        Status
                    </th>

                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        Reason
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                        Action
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-gray-100">

                @forelse($leaves as $leave)

                <tr class="hover:bg-gray-50 transition">

                    <td class="px-6 py-4 font-medium text-gray-800">
                        {{ $leave->employee->name }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $leave->from_date }}
                    </td>

                    <td class="px-6 py-4 text-gray-600">
                        {{ $leave->to_date }}
                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($leave->status == 'pending')
                            <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full text-sm font-medium">
                                Pending
                            </span>
                        @elseif($leave->status == 'approved')
                            <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                                Approved
                            </span>
                        @else
                            <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                                Rejected
                            </span>
                        @endif

                    </td>

                    <td class="px-6 py-4 text-gray-600 max-w-xs">
                        {{ $leave->reason }}
                    </td>

                    <td class="px-6 py-4 text-center">

                        @if($leave->status == 'pending')

                            <a href="{{ route('leave.approve', $leave->id) }}"
                               class="inline-block bg-green-500 hover:bg-green-600 text-white px-3 py-1 rounded-md text-sm transition">
                                Approve
                            </a>

                            <a href="{{ route('leave.reject', $leave->id) }}"
                               class="inline-block bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded-md text-sm transition ml-2">
                                Reject
                            </a>

                        @else

                            <a href="{{ route('leave_requests.edit', $leave->id) }}" class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded-md text-sm">
                                Edit Status
                            </a>

                        @endif

                    </td>

                </tr>

                @empty

                <tr>

                    <td colspan="6"
                        class="text-center py-8 text-gray-500">

                        No leave requests found.

                    </td>

                </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</div>

@endsection