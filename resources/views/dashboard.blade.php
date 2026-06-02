@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')

<!-- ================= KPI CARDS ================= -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Employees</h3>
        <p class="text-2xl font-bold">{{ $totalEmployees }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Active Employees</h3>
        <p class="text-2xl font-bold text-green-600">{{ $activeEmployees }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Departments</h3>
        <p class="text-2xl font-bold">{{ $totalDepartments }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Pending Leaves</h3>
        <p class="text-2xl font-bold text-yellow-500">{{ $pendingLeaves }}</p>
    </div>

</div>

<!-- ================= SECOND ROW CARDS ================= -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Approved Leaves</h3>
        <p class="text-2xl font-bold text-green-600">{{ $approvedLeaves }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Rejected Leaves</h3>
        <p class="text-2xl font-bold text-red-600">{{ $rejectedLeaves }}</p>
    </div>

    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-gray-500">Total Departments</h3>
        <p class="text-2xl font-bold">{{ $totalDepartments }}</p>
    </div>

</div>

<!-- ================= CHARTS ================= -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- LEAVE CHART -->
    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-lg font-bold mb-4">Leave Statistics</h3>
        <canvas id="leaveChart"></canvas>
    </div>

    <!-- DEPARTMENT CHART -->
    <div class="bg-white p-5 rounded shadow">
        <h3 class="text-lg font-bold mb-4">Department Employees</h3>
        <canvas id="deptChart"></canvas>
    </div>

</div>

<!-- ================= CHART JS ================= -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // ================= LEAVE CHART =================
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
                backgroundColor: ['#facc15', '#22c55e', '#ef4444']
            }]
        }
    });

    // ================= DEPARTMENT CHART =================
    new Chart(document.getElementById('deptChart'), {
        type: 'bar',
        data: {
            labels: {!! json_encode($departmentWiseEmployees->pluck('name')) !!},
            datasets: [{
                label: 'Employees',
                data: {!! json_encode($departmentWiseEmployees->pluck('employees_count')) !!},
                backgroundColor: '#3b82f6'
            }]
        }
    });
</script>

@endsection