<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
tailwind.config = {
    darkMode: 'class'
}
</script>
</head>

<body class="bg-gradient-to-br from-slate-100 via-blue-50 to-indigo-100 min-h-screen transition-all duration-300 dark:bg-slate-900 dark:from-slate-900 dark:via-slate-800 dark:to-slate-900">
<!-- HEADER -->
<div class="bg-white/80 dark:bg-slate-800/80 backdrop-blur-lg shadow-lg px-6 py-4 flex items-center justify-between sticky top-0 z-50 border-b border-gray-200 dark:border-slate-700">

    <div>
        <h1 class="text-3xl font-bold text-indigo-700 dark:text-indigo-400">
            Employee Dashboard
        </h1>
    </div>

    <div class="flex items-center gap-3">

        <button id="themeToggle"
            class="bg-gray-200 dark:bg-slate-700 px-4 py-2 rounded-lg hover:scale-105 transition">
            🌙
        </button>

        <form method="POST" action="/logout">
            @csrf
            <button class="bg-red-500 hover:bg-red-600 text-white px-5 py-2 rounded-xl shadow-lg transition hover:scale-105">
                Logout
            </button>
        </form>

    </div>

</div>

<!-- CONTENT -->
<div class="p-6 max-w-6xl mx-auto">

    <!-- WELCOME -->
    <div class="mb-8 bg-white/70 dark:bg-slate-800/70 backdrop-blur-lg rounded-3xl p-8 shadow-xl">

    <h2 class="text-3xl font-bold text-gray-800 dark:text-white">
        Welcome Back,
        <span class="text-indigo-600">
            {{ auth()->user()->name }}
        </span>
        👋
    </h2>

    <p class="text-gray-500 dark:text-gray-300 mt-2">
        Manage your leaves and profile information from one place.
    </p>

</div>

    <!-- INFO CARDS -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

        <!-- PROFILE CARD -->
        <div class="bg-white dark:bg-slate-800 rounded-3xl p-6 shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300">

    <div class="flex justify-between items-center mb-4">
        <h3 class="font-semibold text-gray-600 dark:text-gray-300">
            My Profile
        </h3>

        <span class="text-4xl">
            🤓
        </span>
    </div>

    <p class="text-gray-700 dark:text-white">
        {{ auth()->user()->name }}
    </p>

    <p class="text-gray-500 dark:text-gray-300">
        {{ auth()->user()->email }}
    </p>

</div>
        <!-- total leave -->
        <div class="bg-gradient-to-r from-pink-500 to-rose-500 text-white rounded-3xl p-6 shadow-lg hover:scale-105 transition">

    <div class="flex justify-between">
        <div>
            <p>Total Leaves</p>
            <h2 class="text-4xl font-bold">
                {{ $totalleave }}
            </h2>
        </div>

        <div class="text-5xl">
            🗓️
        </div>
    </div>

</div>
        <!-- PENDING -->
        <div class="bg-gradient-to-r from-yellow-400 to-orange-400 text-white rounded-3xl p-6 shadow-lg hover:scale-105 transition">

    <div class="flex justify-between">

        <div>
            <p>Pending</p>
            <h2 class="text-4xl font-bold">
                {{ $pendingCount }}
            </h2>
        </div>

        <span class="text-5xl">🫣</span>

    </div>

</div>
        <!-- APPROVED -->
        <div class="bg-gradient-to-r from-green-500 to-emerald-500 text-white rounded-3xl p-6 shadow-lg hover:scale-105 transition">

    <div class="flex justify-between">

        <div>
            <p>Approved</p>
            <h2 class="text-4xl font-bold">
                {{ $approvedCount }}
            </h2>
        </div>

        <span class="text-5xl">🕺</span>

    </div>

</div>

        <!-- REJECTED -->
        <div class="bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-3xl p-6 shadow-lg hover:scale-105 transition">

    <div class="flex justify-between">

        <div>
            <p>Rejected</p>
            <h2 class="text-4xl font-bold">
                {{ $rejectedCount }}
            </h2>
        </div>

        <span class="text-5xl">💔</span>

    </div>

</div>
    <!-- total leave balance -->
    <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white rounded-3xl p-6 shadow-lg hover:scale-105 transition">

    <div class="flex justify-between">

        <div>
            <p>Leave Balance</p>
            <h2 class="text-4xl font-bold">
                {{ $remainingBalance }}
            </h2>
        </div>

        <span class="text-5xl">🏖️</span>

    </div>

</div>

    </div>

    <!-- QUICK ACTIONS -->
    <div class="mt-10 bg-white dark:bg-slate-800 rounded-3xl shadow-xl p-6">

    <h3 class="text-xl font-bold mb-6 dark:text-white">
        Quick Actions
    </h3>

    <div class="flex flex-wrap gap-4">

        <a href="/leave_requests/create"
           class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl shadow-lg transition hover:scale-105">

            🙏 Apply Leave

        </a>

        <a href="{{ route('dashboard.employee.leaves') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-6 py-3 rounded-xl shadow-lg transition hover:scale-105">

            📋 My Leaves

        </a>

    </div>

</div>

</div>
<script>

const toggleBtn = document.getElementById('themeToggle');

toggleBtn.addEventListener('click', () => {

    document.documentElement.classList.toggle('dark');

    if(document.documentElement.classList.contains('dark')){

        localStorage.theme = 'dark';
        toggleBtn.innerHTML = '☀️';

    } else {

        localStorage.theme = 'light';
        toggleBtn.innerHTML = '🌙';

    }

});

if(localStorage.theme === 'dark'){

    document.documentElement.classList.add('dark');
    toggleBtn.innerHTML = '☀️';

}

</script>
</body>
</html>