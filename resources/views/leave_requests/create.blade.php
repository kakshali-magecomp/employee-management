<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Leave Request</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Apply for Leave</h1>

        <form action="{{ route('leave_requests.store') }}" method="POST" class="bg-white shadow rounded p-4" >
            @csrf
            <div class="mb-4">
                <label for="from_date" class="block text-gray-700">From Date:</label>
                <input type="date" id="from_date" name="from_date" class="w-full border rounded px-3 py-2">
            </div>

            <div class="mb-4">
                <label for="to_date" class="block text-gray-700">To Date:</label>
                <input type="date" id="to_date" name="to_date" class="w-full border rounded px-3 py-2">
            </div>
            <div class="mb-4">
                <label for="reason" class="block text-gray-700">Reason:</label>
                <textarea id="reason" name="reason" class="w-full border rounded px-3 py-2"></textarea>
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
            <a href="{{ route('dashboard.employee') }}" class="bg-gray-600 text-white px-4 py-2 rounded ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>