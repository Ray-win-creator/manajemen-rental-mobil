<x-layout-guest title="Selamat Datang">
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-blue-50 to-indigo-100 py-12 px-4 sm:px-6 lg:px-8">
        <div class="max-w-md w-full space-y-8">
            <div>
                <div class="mx-auto flex justify-center">
                    <div class="w-20 h-20 rounded-full bg-gradient-to-r from-blue-600 to-indigo-700 flex items-center justify-center">
                        <i class="fas fa-car text-yellow-400 text-3xl"></i>
                    </div>
                </div>
                <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                    Selamat Datang di Rental Mobil
                </h2>
                <p class="mt-2 text-center text-sm text-gray-600">
                    Sistem Manajemen Rental Mobil
                </p>
            </div>
            <div class="mt-8 bg-white py-8 px-4 shadow rounded-lg sm:px-10">
                <p class="text-gray-600">
                    Kelola mobil, stok, dan transaksi dengan mudah dan efisien. 
                    Sistem ini dirancang untuk membantu Anda mengelola rental mobil dengan lebih profesional.
                </p>
                
                <div class="mt-8 space-y-4">
                    <a href="/login" class="w-full flex items-center justify-center px-4 py-3 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg hover:from-blue-700 hover:to-indigo-800 transition duration-300 shadow-md">
                        <i class="fas fa-sign-in-alt mr-2"></i>Masuk ke Sistem
                    </a>
                    <a href="/register" class="w-full flex items-center justify-center px-4 py-3 bg-white text-blue-600 border border-blue-600 rounded-lg hover:bg-blue-50 transition duration-300">
                        <i class="fas fa-user-plus mr-2"></i>Daftar Akun Baru
                    </a>
                </div>
                
                <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="p-4 bg-blue-50 rounded-lg">
                        <i class="fas fa-car text-blue-600 text-xl"></i>
                        <h3 class="mt-2 font-semibold text-gray-800">Mobil</h3>
                        <p class="mt-1 text-sm text-gray-600">Kelola data mobil</p>
                    </div>
                    <div class="p-4 bg-green-50 rounded-lg">
                        <i class="fas fa-warehouse text-green-600 text-xl"></i>
                        <h3 class="mt-2 font-semibold text-gray-800">Stok</h3>
                        <p class="mt-1 text-sm text-gray-600">Pantau stok mobil</p>
                    </div>
                    <div class="p-4 bg-purple-50 rounded-lg">
                        <i class="fas fa-exchange-alt text-purple-600 text-xl"></i>
                        <h3 class="mt-2 font-semibold text-gray-800">Transaksi</h3>
                        <p class="mt-1 text-sm text-gray-600">Proses transaksi cepat</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-layout-guest>