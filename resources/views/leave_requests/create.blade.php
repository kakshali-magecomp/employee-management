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
            <!-- AI Input -->
<div class="mb-4">
    <label class="block mb-2 font-medium">
        Describe Reason Briefly
    </label>

    <input
        type="text"
        id="prompt"
        class="w-full border rounded-lg p-2"
        placeholder="Example: Fever for 2 days">
</div>

    <!-- Generate Button -->
    <div class="mb-4">
    <button type="button" id="generateBtn" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-lg">
        🤖 Generate AI Reason
    </button>
    </div>

    <!-- Final Reason -->
    <div class="mb-4">
        <label class="block mb-2 font-medium">
            Leave Reason
        </label>

        <textarea id="reason" name="reason" rows="5" class="w-full border rounded-lg p-3" required>
        </textarea>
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
<script>
document.getElementById('generateBtn')
.addEventListener('click', function() {

    let prompt = document.getElementById('prompt').value;

    if(prompt === '') {
        alert('Please enter a short reason first');
        return;
    }

    let generatedReason =
        "I would like to request leave due to " +
        prompt +
        ". I will ensure all pending responsibilities are completed before my absence.";

    document.getElementById('reason').value = generatedReason;
});
</script>
</body>
</html>