<x-layout-default title="Admin">
    <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Daftar Admin</h1>
            <p class="mt-1 text-sm text-gray-500">Kelola pengguna sistem</p>
        </div>
        <div class="mt-4 md:mt-0">
            <a href="/admins/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                <i class="fas fa-plus mr-2"></i>Tambah Admin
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

    <!-- Table -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Nama</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Email</th>
                        <th scope="col" class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Role</th>
                        <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse ($admins as $admin)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $admin->name }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $admin->email }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ ucfirst($admin->role) }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium space-x-2">
                                <a href="/admins/{{ $admin->id }}/edit" class="text-blue-600 hover:text-blue-900">Edit</a>
                                <form action="/admins/{{ $admin->id }}" method="POST" class="inline-block delete-form">
                                    @csrf
                                    @method('DELETE')
                                    <button type="button" class="text-red-600 hover:text-red-900 delete-button">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
                            <i class="fas fa-user-shield text-gray-300 text-2xl mb-2 block"></i>
                            Tidak ada data admin
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Empty State -->
    <div class="mt-8 bg-white rounded-xl shadow-sm p-6 border border-gray-100 text-center">
        <i class="fas fa-user-shield text-gray-300 text-4xl mb-4"></i>
        <h3 class="text-lg font-medium text-gray-900">Belum ada admin</h3>
        <p class="mt-1 text-gray-500">Tambah admin pertama untuk memulai pengelolaan pengguna.</p>
        <div class="mt-6">
            <a href="/admins/create" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                <i class="fas fa-plus mr-2"></i>Tambah Admin Pertama
            </a>
        </div>
    </div>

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
                    
                    showConfirmPopup('Apakah Anda yakin ingin menghapus admin ini?', function(result) {
                        if (result) {
                            form.submit();
                        }
                    });
                });
            });
        });
    </script>
</x-layout-default>