@extends('layouts.app')
<!-- set page title dynamicaly -->
@section('title', 'Admin Dashboard')

@section('content')

<!-- Page Heading -->
<div class="mb-8">
    <h1 class="text-3xl font-bold text-gray-800">
        Admin Dashboard
    </h1>

    <p class="text-gray-500 mt-1">
        Employee Management System Overview
    </p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">

    <!-- Total Employees -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-blue-500 hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Total Employees
        </h3>

        <p class="text-4xl font-bold text-blue-600 mt-2">
            {{ $totalEmployees }}
        </p>
    </div>

    <!-- Total Departments -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-green-500 hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Total Departments
        </h3>

        <p class="text-4xl font-bold text-green-600 mt-2">
            {{ $totalDepartments }}
        </p>
    </div>

    <!-- Active Employees -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-purple-500 hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Active Employees
        </h3>

        <p class="text-4xl font-bold text-purple-600 mt-2">
            {{ $activeEmployees }}
        </p>
    </div>

    <!-- Pending Leaves -->
    <div class="bg-white rounded-xl shadow-md p-6 border-l-4 border-red-500 hover:shadow-lg transition">
        <h3 class="text-gray-500 text-sm font-semibold uppercase">
            Pending Leaves
        </h3>

        <p class="text-4xl font-bold text-red-600 mt-2">
            {{ $pendingLeaves }}
        </p>
    </div>

</div>

<!-- Department Table -->
<div class="bg-white rounded-xl shadow-md overflow-hidden">

    <div class="px-6 py-4 border-b bg-gray-50">
        <h2 class="text-xl font-semibold text-gray-800">
            Department-wise Employee Count
        </h2>
    </div>

    <div class="overflow-x-auto">

        <table class="min-w-full">

            <thead class="bg-gray-100">

                <tr>
                    <th class="px-6 py-4 text-left text-sm font-semibold text-gray-700">
                        Department Name
                    </th>

                    <th class="px-6 py-4 text-center text-sm font-semibold text-gray-700">
                        Employee Count
                    </th>
                </tr>

            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($departmentWiseEmployees as $departmentName => $count)

                    <tr class="hover:bg-gray-50 transition">

                        <td class="px-6 py-4 font-medium text-gray-800">
                            {{ $departmentName }}
                        </td>

                        <td class="px-6 py-4 text-center">

                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $count }}
                            </span>

                        </td>

                    </tr>

                @empty

                    <tr>

                        <td colspan="2"
                            class="px-6 py-8 text-center text-gray-500">

                            No department data available.

                        </td>

                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-8">

    <!-- Leave Chart -->
    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="text-lg font-bold mb-4">
            Leave Status Overview
        </h2>

        <div class="h-64">
            <canvas id="leaveChart"></canvas>
        </div>

    </div>

    <!-- Department Chart -->
    <div class="bg-white p-6 rounded-xl shadow">

        <h2 class="text-lg font-bold mb-4">
            Employees by Department
        </h2>

        <div class="h-80">
            <canvas id="departmentChart"></canvas>
        </div>

    </div>

</div>
</div>
<script>
    // Leave Chart
    new Chart(document.getElementById('leaveChart'), {
        type: 'pie',
        data: {
            labels: ['Pending', 'Approved', 'Rejected'],
            datasets: [{
                data: [
                    {{ $pendingLeaves }},
                    {{ $approvedLeaves }},
                    {{ $rejectedLeaves }}
                ],
                backgroundColor: [
                    '#facc15',
                    '#22c55e',
                    '#ef4444'
                ]
            }]
        }
    });

    // Department Chart
    new Chart(document.getElementById('departmentChart'), {
        type: 'bar',
        data: {
            labels: [
                @foreach($departmentWiseEmployeess as $dept)
                    "{{ $dept->department->name ?? 'N/A' }}",
                @endforeach
            ],
            datasets: [{
                label: 'Employees',
                data: [
                    @foreach($departmentWiseEmployeess as $dept)
                        {{ $dept->total }},
                    @endforeach
                ],
                backgroundColor: '#3b82f6'
            }]
        }
    });
</script>
@endsection