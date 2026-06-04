@extends('layouts.app')

@section('title', 'Manager Dashboard')

@section('content')

<!-- HEADER -->
<div class="mb-8">

    <h1 class="text-4xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-blue-600 to-purple-600">
        👨‍💼 Manager Dashboard
    </h1>

    <p class="text-gray-500 mt-2 text-lg">
        Welcome back, <span class="font-semibold text-blue-600">{{ auth()->user()->name }}</span> 🚀
    </p>

</div>

<!-- STATS -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-6 mb-8">

    <!-- Employees -->
    <div class="bg-gradient-to-r from-blue-500 to-cyan-500 text-white rounded-2xl p-6 shadow-lg hover:scale-105 transition duration-300">

        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm uppercase opacity-80">
                    Team Employees
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $totalEmployees }}
                </h2>
            </div>

            <div class="text-5xl">
                🧑‍💻
            </div>
        </div>

    </div>

    <!-- Active -->
    <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-2xl p-6 shadow-lg hover:scale-105 transition duration-300">

        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm uppercase opacity-80">
                    Active Employees
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $activeEmployees }}
                </h2>
            </div>

            <div class="text-5xl">
                😎
            </div>
        </div>

    </div>

    <!-- Pending -->
    <div class="bg-gradient-to-r from-yellow-400 to-orange-500 text-white rounded-2xl p-6 shadow-lg hover:scale-105 transition duration-300">

        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm uppercase opacity-80">
                    Pending Leaves
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $pendingLeaves }}
                </h2>
            </div>

            <div class="text-5xl">
                🐌
            </div>
        </div>

    </div>

    <!-- Rejected -->
    <div class="bg-gradient-to-r from-red-500 to-pink-500 text-white rounded-2xl p-6 shadow-lg hover:scale-105 transition duration-300">

        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm uppercase opacity-80">
                    Rejected Leaves
                </p>

                <h2 class="text-4xl font-bold mt-2">
                    {{ $rejectedLeaves }}
                </h2>
            </div>

            <div class="text-5xl">
                😵
            </div>
        </div>

    </div>

</div>

<!-- QUICK ACTIONS -->
<div class="bg-white rounded-3xl shadow-lg p-6 mb-8 border border-gray-100">

    <h2 class="text-2xl font-bold mb-5 text-gray-800">
        ⚡ Quick Actions
    </h2>

    <div class="flex flex-wrap gap-4">

        <a href="{{ route('leave_requests.index') }}"
           class="bg-gradient-to-r from-blue-600 to-indigo-600 hover:scale-105 transition text-white px-6 py-3 rounded-xl shadow-lg font-semibold">

            📋 View Leave Requests

        </a>

        <a href="{{ route('employees.index') }}"
           class="bg-gradient-to-r from-green-600 to-emerald-600 hover:scale-105 transition text-white px-6 py-3 rounded-xl shadow-lg font-semibold">

            👨‍💻 View Employees

        </a>

    </div>

</div>

<!-- RESPONSIBILITIES -->
<div class="bg-white rounded-3xl shadow-lg p-6 border border-gray-100">

    <h2 class="text-2xl font-bold mb-6 text-gray-800">
        🎯 Manager Responsibilities
    </h2>

    <div class="grid md:grid-cols-2 gap-5">

        <div class="bg-blue-50 border-l-4 border-blue-500 p-4 rounded-xl hover:shadow-md transition">
            <h3 class="font-bold text-blue-700 mb-2">
                📝 Leave Management
            </h3>

            <p class="text-gray-600">
                Approve or reject employee leave requests.
            </p>
        </div>

        <div class="bg-green-50 border-l-4 border-green-500 p-4 rounded-xl hover:shadow-md transition">
            <h3 class="font-bold text-green-700 mb-2">
                👀 Employee Monitoring
            </h3>

            <p class="text-gray-600">
                Track employee activity and attendance.
            </p>
        </div>

        <div class="bg-purple-50 border-l-4 border-purple-500 p-4 rounded-xl hover:shadow-md transition">
            <h3 class="font-bold text-purple-700 mb-2">
                📈 Performance Tracking
            </h3>

            <p class="text-gray-600">
                Monitor department productivity and growth.
            </p>
        </div>

        <div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 rounded-xl hover:shadow-md transition">
            <h3 class="font-bold text-yellow-700 mb-2">
                🤹 Team Coordination
            </h3>

            <p class="text-gray-600">
                Balance team workload and leave schedules.
            </p>
        </div>

    </div>

</div>

@endsection