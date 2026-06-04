<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leave Requests</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-blue-50 to-indigo-100 min-h-screen">

<div class="max-w-6xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">My Leave Requests</h1>
        <p class="text-gray-500">Track all your leave applications and their status</p>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

        <div class="overflow-x-auto">
            <table class="min-w-full text-sm">

                <!-- TABLE HEAD -->
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="py-3 px-4 text-left">From Date</th>
                        <th class="py-3 px-4 text-left">To Date</th>
                        <th class="py-3 px-4 text-left">Reason</th>
                        <th class="py-3 px-4 text-left">Days</th>
                        <th class="py-3 px-4 text-left">Status</th>
                    </tr>
                </thead>

                <!-- TABLE BODY -->
                <tbody class="divide-y divide-gray-200">

                    @forelse($leaves as $leave)
                    <tr class="hover:bg-gray-50 transition">

                        <td class="py-3 px-4">
                            {{ $leave->from_date }}
                        </td>

                        <td class="py-3 px-4">
                            {{ $leave->to_date }}
                        </td>

                        <td class="py-3 px-4 text-gray-700">
                            {{ $leave->reason }}
                        </td>
                        <td class="py-3 px-4 text-gray-700 font-semibold">
                            {{ $leave->days }} days
                        </td>

                        <!-- STATUS BADGE -->
                        <td class="py-3 px-4">
                            @if($leave->status == 'pending')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-yellow-100 text-yellow-700">
                                    Pending
                                </span>
                            @elseif($leave->status == 'approved')
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                    Approved
                                </span>
                            @else
                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                    Rejected
                                </span>
                            @endif
                        </td>

                    </tr>
                    @empty

                    <!-- EMPTY STATE -->
                    <tr>
                        <td colspan="4" class="text-center py-10 text-gray-500">
                            No leave requests found 😴
                        </td>
                    </tr>

                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    <!-- BACK BUTTON -->
    <div class="mt-6">
        <a href="/dashboard/employee"
           class="inline-block bg-gray-600 hover:bg-gray-700 text-white px-5 py-2 rounded-lg shadow transition">
            ← Back to Dashboard
        </a>
    </div>

</div>

</body>
</html>