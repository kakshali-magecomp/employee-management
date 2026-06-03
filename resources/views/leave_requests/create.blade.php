<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Leave Request</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-blue-50 via-gray-100 to-indigo-100 min-h-screen flex items-center justify-center">

    <div class="w-full max-w-xl bg-white rounded-2xl shadow-xl p-8 mt-10 mb-10">

        <!-- HEADER -->
        <h1 class="text-3xl font-bold text-center text-indigo-700 mb-2">
            Apply for Leave
        </h1>
        <p class="text-center text-gray-500 mb-6">
            Fill in the details carefully before submitting
        </p>

        <!-- FORM -->
        <form action="{{ route('leave_requests.store') }}" method="POST" class="space-y-5">
            @csrf

            <!-- FROM DATE -->
            <div>
                <label for="from_date" class="block text-gray-700 font-medium mb-1">
                    From Date
                </label>
                <input type="date" id="from_date" name="from_date"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- TO DATE -->
            <div>
                <label for="to_date" class="block text-gray-700 font-medium mb-1">
                    To Date
                </label>
                <input type="date" id="to_date" name="to_date"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none">
            </div>

            <!-- REASON -->
            <div>
                <label for="reason" class="block text-gray-700 font-medium mb-1">
                    Reason
                </label>
                <textarea id="reason" name="reason" rows="4"
                    class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-indigo-400 focus:outline-none"
                    placeholder="Write your reason for leave..."></textarea>
            </div>

            <!-- BUTTONS -->
            <div class="flex gap-3 pt-2">

                <button type="submit"
                    class="flex-1 bg-indigo-600 hover:bg-indigo-700 transition text-white font-semibold py-2 rounded-lg shadow">
                    Submit Request
                </button>

                <a href="{{ route('dashboard.employee') }}"
                    class="flex-1 text-center bg-gray-500 hover:bg-gray-600 transition text-white font-semibold py-2 rounded-lg shadow">
                    Cancel
                </a>

            </div>

        </form>
    </div>

</body>
</html>