<!DOCTYPE html>
<html lang="en">
<head>
    <title>Hospital Management System</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body class="bg-gradient-to-r from-blue-600 to-indigo-700 text-white">

<div class="min-h-screen flex items-center justify-center">
    <div class="bg-white text-gray-800 p-10 rounded-2xl shadow-2xl w-full max-w-lg text-center">
        <h1 class="text-3xl font-bold mb-4">🏥 Hospital Management System</h1>
        <p class="mb-6 text-gray-600">Manage doctors, patients & appointments easily</p>

        <div class="flex justify-center gap-4">
            <a href="/login" class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                Login
            </a>
            <a href="/register" class="px-6 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700">
                Register
            </a>
        </div>
    </div>
</div>

</body>
</html>
