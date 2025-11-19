<x-layout-default title="Transaksi" header="Transaksi">
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Daftar Transaksi</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola transaksi rental mobil</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="/transaksis/create" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-md">
                <i class="fas fa-plus mr-2"></i>Tambah Transaksi
            </a>
        </div>
    </div>

    <!-- Popup Notification -->
    <div id="notificationPopup" class="fixed top-4 right-4 hidden z-50">
        <div id="notificationContent" class="px-6 py-4 rounded-lg shadow-lg text-white font-medium transform transition-all duration-300">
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
    @if($transaksis->isEmpty())
    <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
        <i class="fas fa-exchange-alt text-gray-300 text-4xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">Belum ada transaksi</h3>
        <p class="mt-1 text-gray-500">Buat transaksi pertama untuk memulai pengelolaan rental.</p>
        <div class="mt-6">
            <a href="/transaksis/create" class="inline-flex items-center px-4 py-2 bg-gradient-to-r from-blue-600 to-indigo-700 text-white rounded-lg hover:from-blue-700 hover:to-indigo-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                <i class="fas fa-plus mr-2"></i>Buat Transaksi Pertama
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
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Periode Sewa</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Mobil</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total Biaya</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach ($transaksis as $transaksi)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $transaksi->tanggal_sewa->format('d M Y') }} - {{ $transaksi->tanggal_kembali->format('d M Y') }}
                                    <br><small>({{ $transaksi->jumlah_hari }} hari)</small>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $transaksi->mobil->nama_mobil }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $transaksi->jumlah_mobil }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">Rp{{ number_format($transaksi->total_biaya, 0, ',', '.') }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <form action="/transaksis/{{ $transaksi->id }}/status" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <select name="status_pembayaran" onchange="this.form.submit()" class="text-sm rounded focus:ring-blue-500 focus:border-blue-500">
                                        <option value="pending" {{ $transaksi->status_pembayaran == 'pending' ? 'selected' : '' }}>Pending</option>
                                        <option value="lunas" {{ $transaksi->status_pembayaran == 'lunas' ? 'selected' : '' }}>Lunas</option>
                                    </select>
                                </form>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="/transaksis/{{ $transaksi->id }}/edit" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="/transaksis/{{ $transaksi->id }}" method="POST" class="inline-block delete-form">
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
        // Fungsi untuk menampilkan popup notifikasi
        function showNotification(message, type = 'success') {
            const popup = document.getElementById('notificationPopup');
            const content = document.getElementById('notificationContent');
            
            // Set warna berdasarkan tipe notifikasi
            if (type === 'success') {
                content.className = 'px-6 py-4 rounded-lg shadow-lg text-white font-medium bg-green-500';
            } else if (type === 'error') {
                content.className = 'px-6 py-4 rounded-lg shadow-lg text-white font-medium bg-red-500';
            } else {
                content.className = 'px-6 py-4 rounded-lg shadow-lg text-white font-medium bg-blue-500';
            }
            
            // Set pesan
            content.textContent = message;
            
            // Tampilkan popup
            popup.classList.remove('hidden');
            popup.classList.add('animate-fadeIn');
            
            // Sembunyikan popup setelah 3 detik
            setTimeout(() => {
                popup.classList.remove('animate-fadeIn');
                popup.classList.add('animate-fadeOut');
                
                // Hapus elemen setelah animasi selesai
                setTimeout(() => {
                    popup.classList.add('hidden');
                    popup.classList.remove('animate-fadeOut');
                }, 300);
            }, 3000);
        }

        // Periksa apakah ada pesan sukses dari controller
        document.addEventListener('DOMContentLoaded', function() {
            @if(session('success'))
                showNotification('{{ session('success') }}', 'success');
            @endif
            
            @if(session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
            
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
                    
                    showConfirmPopup('Apakah Anda yakin ingin menghapus transaksi ini?', function(result) {
                        if (result) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-layout-default>