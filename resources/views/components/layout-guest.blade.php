<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rental Mobil' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-gradient-to-br from-blue-50 to-indigo-100 min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <div class="bg-white rounded-2xl shadow-xl overflow-hidden">
            <div class="bg-gradient-to-r from-blue-600 to-indigo-700 px-6 py-8 text-center">
                <div class="flex justify-center">
                    <div class="w-16 h-16 rounded-full bg-white bg-opacity-20 flex items-center justify-center">
                        <i class="fas fa-car text-white text-2xl"></i>
                    </div>
                </div>
                <h1 class="mt-4 text-2xl font-bold text-white">{{ $header ?? 'Rental Mobil' }}</h1>
                <p class="mt-2 text-blue-100">{{ $subheader ?? 'Sistem Manajemen Rental Mobil' }}</p>
            </div>
            <div class="px-6 py-8">
                {{ $slot }}
            </div>
        </div>
        <div class="mt-6 text-center">
            <p class="text-gray-600 text-sm">
                &copy; {{ date('Y') }} Rental Mobil. All rights reserved.
            </p>
        </div>
    </div>
    
    @vite('resources/js/app.js')
</body>
</html>