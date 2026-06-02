<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Create Department</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>
    <div class="container mx-auto p-4">
        <h1 class="text-2xl font-bold mb-4">Create Department</h1>

        <form action="/departments" method="POST" class="bg-white shadow rounded p-4">
            @csrf
            <div class="mb-4">
                <label for="name" class="block text-gray-700">Department Name:</label>
                <input type="text" id="name" name="name" class="w-full border rounded px-3 py-2">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Submit</button>
            <a href="/dashboard/admin" class="bg-gray-600 text-white px-4 py-2 rounded ml-2">Cancel</a>
        </form>
    </div>
</body>
</html>