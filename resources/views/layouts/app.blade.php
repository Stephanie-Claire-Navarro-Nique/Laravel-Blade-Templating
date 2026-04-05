<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Student Portal')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50">

    @include('partials.navbar')

    <p class="text-center text-sm text-gray-400 pt-6">School: {{ $school }}</p>

    <h1 class="text-center text-4xl font-bold text-gray-800 pt-1 pb-3">Student Portal</h1>

    <p class="text-center text-2xl text-gray-500 mb-10">Welcome to your dashboard!</p>

    <div class="flex items-center justify-center">
        <div class="bg-white rounded-xl shadow p-8 w-full max-w-md">
            @yield('content')
        </div>
    </div>

</body>
</html>