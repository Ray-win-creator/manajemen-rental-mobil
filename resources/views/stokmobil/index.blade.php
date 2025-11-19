<x-layout-default title="Stok Mobil">
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Stok Mobil</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola stok mobil berdasarkan tanggal</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="/stokmobils/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Stok
            </a>
        </div>
    </div>

    <!-- Popup Konfirmasi -->
    <div id="confirmPopup" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-lg shadow-xl p-6 w-96">
            <div class="flex items-center mb-4">
                <i class="fas fa-exclamation-triangle text-yellow-500 text-2xl mr-3"></i>
                <h3 class="text-lg font-bold text-gray-900">Konfirmasi</h3>
            </div>
            <p class="text-gray-700 mb-6" id="confirmMessage">Apakah Anda yakin ingin melanjutkan?</p>
            <div class="flex justify-end space-x-3">
                <button id="cancelBtn" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                    Batal
                </button>
                <button id="confirmBtn" class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500 transition duration-300">
                    Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Empty State -->
    @if($stokmobils->isEmpty())
    <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
        <i class="fas fa-warehouse text-gray-300 text-4xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">Belum ada stok mobil</h3>
        <p class="mt-1 text-gray-500">Tambah stok mobil untuk memulai pengelolaan inventaris.</p>
        <div class="mt-6">
            <a href="/stokmobils/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                <i class="fas fa-plus mr-2"></i>Tambah Stok Pertama
            </a>
        </div>
    </div>
    @else
    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobil</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Stok</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($stokmobils as $stokmobil)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $stokmobil->tanggal->format('d M Y') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $stokmobil->mobil->nama_mobil }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $stokmobil->stok }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="/stokmobils/{{ $stokmobil->id }}/edit" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="/stokmobils/{{ $stokmobil->id }}" method="POST" class="inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900 delete-button">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menampilkan popup konfirmasi
            function showConfirmPopup(message, callback) {
                const popup = document.getElementById('confirmPopup');
                const messageEl = document.getElementById('confirmMessage');
                const confirmBtn = document.getElementById('confirmBtn');
                const cancelBtn = document.getElementById('cancelBtn');
                
                // Set pesan konfirmasi
                messageEl.textContent = message;
                
                // Tampilkan popup
                popup.classList.remove('hidden');
                
                // Event listener untuk tombol konfirmasi
                const handleConfirm = function() {
                    callback(true);
                    popup.classList.add('hidden');
                    confirmBtn.removeEventListener('click', handleConfirm);
                    cancelBtn.removeEventListener('click', handleCancel);
                };
                
                // Event listener untuk tombol batal
                const handleCancel = function() {
                    callback(false);
                    popup.classList.add('hidden');
                    confirmBtn.removeEventListener('click', handleConfirm);
                    cancelBtn.removeEventListener('click', handleCancel);
                };
                
                confirmBtn.addEventListener('click', handleConfirm);
                cancelBtn.addEventListener('click', handleCancel);
            }
            
            // Tambahkan event listener untuk tombol hapus
            const deleteButtons = document.querySelectorAll('.delete-button');
            deleteButtons.forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault();
                    const form = this.closest('.delete-form');
                    
                    showConfirmPopup('Apakah Anda yakin ingin menghapus data stok mobil ini?', function(result) {
                        if (result) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-layout-default>