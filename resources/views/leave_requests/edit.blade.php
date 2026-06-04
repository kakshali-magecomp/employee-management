@extends('layouts.app')

@section('title', 'Review Leave Request')

@section('content')

<div class="max-w-4xl mx-auto">

    <!-- Header -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            Review Leave Request
        </h1>
        <p class="text-gray-500">
            Approve, reject, or update employee leave status
        </p>
    </div>

    <div class="bg-white rounded-xl shadow-lg overflow-hidden">

        <!-- Employee Info -->
        <div class="bg-gray-50 border-b p-6">

            <h2 class="text-xl font-semibold mb-4">
                Employee Information
            </h2>

            <div class="grid grid-cols-2 gap-4">

                <div>
                    <p class="text-gray-500">Employee Name</p>
                    <p class="font-semibold">
                        {{ $leave->employee->name }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Department</p>
                    <p class="font-semibold">
                        {{ $leave->employee->department->name ?? 'N/A' }}
                    </p>
                </div>

            </div>

        </div>

        <!-- Leave Details -->
        <div class="p-6">

            <h2 class="text-xl font-semibold mb-4">
                Leave Details
            </h2>

            <div class="grid md:grid-cols-2 gap-6">

                <div>
                    <p class="text-gray-500">From Date</p>
                    <p class="font-semibold">
                        {{ $leave->from_date }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">To Date</p>
                    <p class="font-semibold">
                        {{ $leave->to_date }}
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Total Days</p>
                    <p class="font-semibold text-blue-600">
                        {{ $leave->days }} Days
                    </p>
                </div>

                <div>
                    <p class="text-gray-500">Current Status</p>

                    @if($leave->status == 'approved')
                        <span class="bg-green-100 text-green-700 px-3 py-1 rounded-full">
                            Approved
                        </span>
                    @elseif($leave->status == 'rejected')
                        <span class="bg-red-100 text-red-700 px-3 py-1 rounded-full">
                            Rejected
                        </span>
                    @else
                        <span class="bg-yellow-100 text-yellow-700 px-3 py-1 rounded-full">
                            Pending
                        </span>
                    @endif

                </div>

            </div>

            <!-- Reason -->
            <div class="mt-6">

                <p class="text-gray-500 mb-2">
                    Reason
                </p>

                <div class="bg-gray-50 border rounded-lg p-4">
                    {{ $leave->reason }}
                </div>

            </div>

            <!-- Update Form -->
            <form action="{{ route('leave_requests.update', $leave->id) }}"
                  method="POST"
                  class="mt-8">

                @csrf
                @method('PUT')

                <label class="block font-medium mb-2">
                    Change Status
                </label>

                <select name="status"
                        class="w-full border rounded-lg p-3 mb-4">

                    <option value="pending"
                        {{ $leave->status == 'pending' ? 'selected' : '' }}>
                        Pending
                    </option>

                    <option value="approved"
                        {{ $leave->status == 'approved' ? 'selected' : '' }}>
                        Approved
                    </option>

                    <option value="rejected"
                        {{ $leave->status == 'rejected' ? 'selected' : '' }}>
                        Rejected
                    </option>

                </select>

                <div class="flex gap-3">

                    <button type="submit"
                            class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg">
                        Update Status
                    </button>

                    <a href="{{ route('leave_requests.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded-lg">
                        Back
                    </a>

                </div>

            </form>

        </div>

    </div>

</div>

@endsection