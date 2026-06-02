<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee leave </title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">My Leave Requests</h1>

        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr>
                    <th class="py-2 px-4 border-b">From Date</th>
                    <th class="py-2 px-4 border-b">To Date</th>
                    <th class="py-2 px-4 border-b">Reason</th>
                    <th class="py-2 px-4 border-b">Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach($leaves as $leave)
                <tr>
                    <td class="py-2 px-4 border-b">{{ $leave->from_date }}</td>
                    <td class="py-2 px-4 border-b">{{ $leave->to_date }}</td>
                    <td class="py-2 px-4 border-b">{{ $leave->reason }}</td>
                    <td class="py-2 px-4 border-b capitalize">{{ $leave->status }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <a href="/dashboard/employee"
           class="bg-gray-600 text-white px-4 py-2 rounded inline-block mt-4">
            Back to Dashboard
        </a>
</body>
</html>