@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')

<!-- Page Header -->
<div class="mb-8">

    <h1 class="text-3xl font-bold text-gray-800">
        Manager Dashboard
    </h1>

    <p class="text-gray-500 mt-1">
        Welcome, {{ auth()->user()->name }}
    </p>

</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Team Employees -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">

        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Team Employees
        </h3>

        <p class="text-4xl font-bold text-blue-600 mt-2">
            {{ $totalEmployees }}
        </p>

    </div>

    <!-- Active Employees -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">

        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Active Employees
        </h3>

        <p class="text-4xl font-bold text-green-600 mt-2">
            {{ $activeEmployees }}
        </p>

    </div>

    <!-- Pending Leaves -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-yellow-500 hover:shadow-lg transition">

        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Pending Leaves
        </h3>

        <p class="text-4xl font-bold text-yellow-500 mt-2">
            {{ $pendingLeaves }}
        </p>

    </div>

    <!-- Rejected Leaves -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition">

        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Rejected Leaves
        </h3>

        <p class="text-4xl font-bold text-red-600 mt-2">
            {{ $rejectedLeaves }}
        </p>

    </div>

</div>

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-md p-6 mb-8">

    <h2 class="text-xl font-semibold text-gray-800 mb-4">
        Quick Actions
    </h2>

    <div class="flex flex-wrap gap-4">

        <a href="{{ route('leave_requests.index') }}"
           class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition">
            View Leave Requests
        </a>

        <a href="{{ route('employees.index') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-5 py-2 rounded-lg shadow transition">
            View Employees
        </a>

    </div>

</div>

<!-- Manager Responsibilities -->
<div class="bg-white rounded-xl shadow-md p-6">

    <h2 class="text-xl font-semibold text-gray-800 mb-4">
        Manager Responsibilities
    </h2>

    <div class="space-y-3">

        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-blue-500 rounded-full"></span>
            <p class="text-gray-700">
                Approve or reject leave requests
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-green-500 rounded-full"></span>
            <p class="text-gray-700">
                Monitor employee activity
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-purple-500 rounded-full"></span>
            <p class="text-gray-700">
                Track department performance
            </p>
        </div>

        <div class="flex items-center gap-3">
            <span class="w-3 h-3 bg-yellow-500 rounded-full"></span>
            <p class="text-gray-700">
                Manage team leave requests
            </p>
        </div>

    </div>

</div>

@endsection