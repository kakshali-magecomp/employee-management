@php
    $authUser = auth()->user();
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 bg-blue-900 min-h-screen text-white p-5">

        <h1 class="text-2xl font-bold mb-6">
            EMS Panel
        </h1>

        <ul class="space-y-3">

            {{-- Dashboard --}}
            @if($authUser->role == 'admin')
                <li>
                    <a href="{{ route('dashboard.admin') }}"
                       class="block hover:bg-blue-700 p-2 rounded">
                        Admin Dashboard
                    </a>
                </li>
            @elseif($authUser->role == 'manager')
                <li>
                    <a href="{{ route('dashboard.manager') }}"
                       class="block hover:bg-blue-700 p-2 rounded">
                        Manager Dashboard
                    </a>
                </li>
            @else
                <li>
                    <a href="{{ route('dashboard.employee') }}"
                       class="block hover:bg-blue-700 p-2 rounded">
                        Employee Dashboard
                    </a>
                </li>
            @endif

            {{-- Admin & Manager --}}
            @if(in_array($authUser->role, ['admin', 'manager']))
                <li>
                    <a href="{{ route('employees.index') }}"
                       class="block hover:bg-blue-700 p-2 rounded">
                        Employees
                    </a>
                </li>
            @endif

            {{-- Admin Only --}}
            @if($authUser->role == 'admin')
                <li>
                    <a href="{{ route('departments.index') }}"
                       class="block hover:bg-blue-700 p-2 rounded">
                        Departments
                    </a>
                </li>
            @endif

            {{-- All Users --}}
            <li>
                <a href="{{ route('leave_requests.index') }}"
                   class="block hover:bg-blue-700 p-2 rounded">
                    Leave Requests
                </a>
            </li>

        </ul>

    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-6">

        <!-- TOP BAR -->
        <div class="flex justify-between items-center mb-6 bg-white p-4 rounded shadow">

            <div>
                <h2 class="text-2xl font-bold">
                    @yield('title')
                </h2>

                <p class="text-gray-600 text-sm">
                    Welcome,
                    <strong>{{ $authUser->name }}</strong>
                    ({{ ucfirst($authUser->role) }})
                </p>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                    class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700">
                    Logout
                </button>
            </form>

        </div>

        <!-- PAGE CONTENT -->
        @yield('content')

    </div>

</div>

</body>
</html>