<x-layout-default title="Mobil">
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Daftar Mobil</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola data mobil rental Anda</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="/mobils/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Mobil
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
    @if($mobils->isEmpty())
    <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
        <i class="fas fa-car text-gray-300 text-4xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">Belum ada mobil</h3>
        <p class="mt-1 text-gray-500">Tambah mobil pertama Anda untuk memulai pengelolaan rental.</p>
        <div class="mt-6">
            <a href="/mobils/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                <i class="fas fa-plus mr-2"></i>Tambah Mobil Pertama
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama Mobil</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tipe</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Harga/Hari</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($mobils as $mobil)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $mobil->nama_mobil }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $mobil->tipe_mobil }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Rp{{ number_format($mobil->harga_per_hari, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="/mobils/{{ $mobil->id }}/edit" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="/mobils/{{ $mobil->id }}" method="POST" class="inline-block delete-form">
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
                    
                    showConfirmPopup('Apakah Anda yakin ingin menghapus mobil ini?', function(result) {
                        if (result) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-layout-default>