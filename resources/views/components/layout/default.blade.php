<!DOCTYPE html>
<html lang="en" class="h-full">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'Rental Mobil' }}</title>
    @vite('resources/css/app.css')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="h-full bg-gray-100">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <div class="w-64 bg-gradient-to-b from-blue-700 to-blue-900 text-white flex flex-col shadow-xl">
            <div class="p-5 border-b border-blue-600">
                <h1 class="text-xl font-bold flex items-center">
                    <i class="fas fa-car mr-3 text-yellow-400"></i>
                    <span>Rental Mobil</span>
                </h1>
            </div>
            <nav class="flex-1 overflow-y-auto py-4">
                <a href="{{ route('dashboard') }}" 
                   class="flex items-center px-5 py-3 text-blue-100 hover:bg-blue-600 hover:text-white rounded-r-full mx-2 transition-colors duration-300 {{ request()->routeIs('dashboard') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-tachometer-alt mr-3"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('transaksis.index') }}" 
                   class="flex items-center px-5 py-3 text-blue-100 hover:bg-blue-600 hover:text-white rounded-r-full mx-2 transition-colors duration-300 {{ request()->routeIs('transaksis.*') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-exchange-alt mr-3"></i>
                    <span>Transaksi</span>
                </a>
                
                <a href="{{ route('mobils.index') }}" 
                   class="flex items-center px-5 py-3 text-blue-100 hover:bg-blue-600 hover:text-white rounded-r-full mx-2 transition-colors duration-300 {{ request()->routeIs('mobils.*') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-car mr-3"></i>
                    <span>Mobil</span>
                </a>
                
                <a href="{{ route('stokmobils.index') }}" 
                   class="flex items-center px-5 py-3 text-blue-100 hover:bg-blue-600 hover:text-white rounded-r-full mx-2 transition-colors duration-300 {{ request()->routeIs('stokmobils.*') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-warehouse mr-3"></i>
                    <span>Stok Mobil</span>
                </a>
                
                <a href="{{ route('admins.index') }}" 
                   class="flex items-center px-5 py-3 text-blue-100 hover:bg-blue-600 hover:text-white rounded-r-full mx-2 transition-colors duration-300 {{ request()->routeIs('admins.*') ? 'bg-blue-600 text-white border-l-4 border-yellow-400' : '' }}">
                    <i class="fas fa-user-shield mr-3"></i>
                    <span>Admin</span>
                </a>
            </nav>
            
            <div class="p-4 border-t border-blue-600">
                <div class="flex items-center mb-4">
                    <div class="w-10 h-10 rounded-full bg-blue-500 flex items-center justify-center text-white">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium">{{ session('user_name', 'User') }}</p>
                        <p class="text-xs text-blue-200 capitalize">{{ session('user_role', 'admin') }}</p>
                    </div>
                </div>
                
                <a href="{{ route('logout') }}"
                   onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
                   class="flex items-center px-3 py-2 text-red-300 hover:bg-red-500 hover:text-white rounded-lg transition-colors duration-300">
                    <i class="fas fa-sign-out-alt mr-3"></i>
                    <span>Logout</span>
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="hidden">
                    @csrf
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col overflow-hidden">
            <!-- Top Navigation -->
            <header class="bg-white shadow-sm">
                <div class="flex items-center justify-between p-4">
                    <div class="flex items-center">
                        <h2 class="text-xl font-semibold text-gray-800">{{ $header ?? 'Dashboard' }}</h2>
                    </div>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <button class="text-gray-500 hover:text-gray-700">
                                <i class="fas fa-bell text-xl"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Flash Messages -->
            @if(session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-700 px-4 py-3 mx-4 mt-4 rounded-lg shadow-sm" role="alert">
                    <div class="flex">
                        <div class="py-1">
                            <i class="fas fa-check-circle text-xl mr-2"></i>
                        </div>
                        <div>
                            <p class="font-medium">Berhasil!</p>
                            <p>{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 mx-4 mt-4 rounded-lg shadow-sm" role="alert">
                    <div class="flex">
                        <div class="py-1">
                            <i class="fas fa-exclamation-circle text-xl mr-2"></i>
                        </div>
                        <div>
                            <p class="font-medium">Error!</p>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-500 text-red-700 px-4 py-3 mx-4 mt-4 rounded-lg shadow-sm" role="alert">
                    <div class="flex">
                        <div class="py-1">
                            <i class="fas fa-exclamation-triangle text-xl mr-2"></i>
                        </div>
                        <div>
                            <p class="font-medium">Whoops! Terjadi kesalahan.</p>
                            <ul class="list-disc list-inside mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Content -->
            <main class="flex-1 overflow-y-auto p-6 bg-gray-50">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>