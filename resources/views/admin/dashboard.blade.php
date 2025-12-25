<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-gray-800 p-4 text-white flex justify-between">
        <h1 class="text-xl font-bold">Admin Dashboard</h1>
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="bg-red-500 hover:bg-red-700 px-4 py-2 rounded">Logout</button>
        </form>
    </nav>
    <div class="container mx-auto p-6">
        <h2 class="text-2xl font-bold mb-4">Welcome, Admin!</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">Total UMKMs</h3>
                <p class="text-3xl">0</p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">Total Products</h3>
                <p class="text-3xl">0</p>
            </div>
            <div class="bg-white p-6 rounded shadow">
                <h3 class="text-lg font-bold">Total Categories</h3>
                <p class="text-3xl">0</p>
            </div>
        </div>
    </div>
</body>
</html>
