<x-layout-default title="Tambah Mobil">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Mobil Baru</h1>
        <p class="mt-1 text-sm text-gray-500">Tambahkan mobil baru ke dalam sistem</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="/mobils" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Mobil</label>
                    <input type="text" name="nama_mobil" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Mobil</label>
                    <select name="tipe_mobil" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                        <option value="">Pilih Tipe</option>
                        <option value="Reguler">Reguler</option>
                        <option value="Premium">Premium</option>
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Harga per Hari (Rp)</label>
                    <input type="number" name="harga_per_hari" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <a href="/mobils" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                    <i class="fas fa-save mr-2"></i>Simpan Mobil
                </button>
            </div>
        </form>
    </div>
</x-layout-default>