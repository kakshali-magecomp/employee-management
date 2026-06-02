<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Management System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100">

<div class="flex">

    <!-- SIDEBAR -->
    <div class="w-64 bg-blue-900 min-h-screen text-white p-5">
        <h1 class="text-2xl font-bold mb-6">EMS Panel</h1>

        <ul class="space-y-3">
            <li><a href="/employees" class="block hover:bg-blue-700 p-2 rounded">Employees</a></li>
            <li><a href="/departments" class="block hover:bg-blue-700 p-2 rounded">Departments</a></li>
            <li><a href="/leave_requests" class="block hover:bg-blue-700 p-2 rounded">Leave Requests</a></li>
        </ul>
    </div>

    <!-- MAIN CONTENT -->
    <div class="flex-1 p-6">

        <!-- TOP BAR -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">@yield('title')</h2>

            <form method="POST" action="/logout">
                @csrf
                <!-- <button class="bg-red-500 text-white px-4 py-2 rounded">
                    Logout
                </button> -->
                <a href="/logout" class="bg-red-600 text-white px-4 py-2 rounded inline-block ml-2">
                    Logout
                </a>
                
            </form>
        </div>

        <!-- CONTENT -->
        @yield('content')

    </div>

</div>

</body>
</html>