<x-layout-default title="Edit Stok Mobil">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Stok Mobil</h1>
        <p class="mt-1 text-sm text-gray-500">Ubah informasi stok mobil</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="/stokmobils/{{ $stokmobil->id }}" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ $stokmobil->tanggal->format('Y-m-d') }}" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobil</label>
                    <select name="mobil_id" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                        <option value="">Pilih Mobil</option>
                        @foreach ($mobils as $mobil)
                            <option value="{{ $mobil->id }}" {{ $mobil->id == $stokmobil->mobil_id ? 'selected' : '' }}>{{ $mobil->nama_mobil }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Stok</label>
                    <input type="number" name="stok" value="{{ $stokmobil->stok }}" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <a href="/stokmobils" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                    <i class="fas fa-save mr-2"></i>Update Stok
                </button>
            </div>
        </form>
    </div>
</x-layout-default>