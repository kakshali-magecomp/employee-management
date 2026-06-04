@php
use Illuminate\Support\Str;
@endphp

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Leave Requests</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gradient-to-br from-gray-100 via-blue-50 to-indigo-100 min-h-screen">

<div class="max-w-7xl mx-auto p-6">

    <!-- HEADER -->
    <div class="mb-6">
        <h1 class="text-3xl font-bold text-gray-800">
            My Leave Requests
        </h1>

        <p class="text-gray-500 mt-1">
            Track all your leave applications and their status
        </p>
    </div>

    <!-- TABLE CARD -->
    <div class="bg-white shadow-xl rounded-2xl overflow-hidden">

        <div class="px-6 py-4 border-b bg-gray-50">
            <h2 class="text-lg font-semibold text-gray-700">
                Leave History
            </h2>
        </div>

        <div class="overflow-x-auto">

            <table class="w-full table-fixed">

                <!-- TABLE HEAD -->
                <thead class="bg-indigo-600 text-white">

                    <tr>
                        <th class="w-32 py-4 px-4 text-left">
                            From Date
                        </th>

                        <th class="w-32 py-4 px-4 text-left">
                            To Date
                        </th>

                        <th class="w-24 py-4 px-4 text-center">
                            Days
                        </th>

                        <th class="w-96 py-4 px-4 text-left">
                            Reason
                        </th>

                        <th class="w-32 py-4 px-4 text-center">
                            Status
                        </th>
                    </tr>

                </thead>

                <!-- TABLE BODY -->
                <tbody class="divide-y divide-gray-200 bg-white">

                    @forelse($leaves as $leave)

                    <tr class="hover:bg-gray-50 transition">

                        <!-- FROM DATE -->
                        <td class="py-4 px-4 text-gray-700">
                            {{ \Carbon\Carbon::parse($leave->from_date)->format('d M Y') }}
                        </td>

                        <!-- TO DATE -->
                        <td class="py-4 px-4 text-gray-700">
                            {{ \Carbon\Carbon::parse($leave->to_date)->format('d M Y') }}
                        </td>

                        <!-- DAYS -->
                        <td class="py-4 px-4 text-center">
                            <span class="bg-blue-100 text-blue-700 px-3 py-1 rounded-full text-sm font-semibold">
                                {{ $leave->days }}
                            </span>
                        </td>

                        <!-- REASON -->
                        <td class="py-4 px-4 text-gray-700">

                            <div
                                class="max-w-md break-words leading-relaxed"
                                title="{{ $leave->reason }}"
                            >
                                {{ Str::limit($leave->reason, 80) }}
                            </div>

                        </td>

                        <!-- STATUS -->
                        <td class="py-4 px-4 text-center">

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

                    <tr>

                        <td colspan="5" class="text-center py-12">

                            <div class="flex flex-col items-center">

                                <div class="text-5xl mb-3">
                                    😴
                                </div>

                                <p class="text-gray-500">
                                    No leave requests found.
                                </p>

                            </div>

                        </td>

                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

    <!-- BACK BUTTON -->
    <div class="mt-6">

        <a href="{{ route('dashboard.employee') }}"
           class="inline-flex items-center bg-gray-700 hover:bg-gray-800 text-white px-5 py-3 rounded-lg shadow transition">

            ← Back to Dashboard

        </a>

    </div>

</div>

</body>
</html>