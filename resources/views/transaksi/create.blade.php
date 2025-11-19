<x-layout-default title="Tambah Transaksi">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Tambah Transaksi Baru</h1>
        <p class="mt-1 text-sm text-gray-500">Buat transaksi rental mobil baru</p>
    </div>

    <!-- Popup Notification -->
    <div id="notificationPopup" class="fixed top-4 right-4 hidden z-50">
        <div id="notificationContent" class="px-6 py-4 rounded-lg shadow-lg text-white font-medium transform transition-all duration-300">
        </div>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="/transaksis" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mobil</label>
                    <select name="mobil_id" id="mobil_id" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                        <option value="">Pilih Mobil</option>
                         @foreach ($mobils as $mobil)
                            <option value="{{ $mobil->id }}" data-harga="{{ $mobil->harga_per_hari }}">{{ $mobil->nama_mobil }} - Rp{{ number_format($mobil->harga_per_hari, 0, ',', '.') }}/hari</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Sewa</label>
                    <input type="date" name="tanggal_sewa" id="tanggal_sewa" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tanggal Kembali</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Mobil</label>
                    <input type="number" name="jumlah_mobil" id="jumlah_mobil" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300" min="1" value="1">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Jumlah Hari</label>
                    <input type="text" id="jumlah_hari" readonly class="block w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-900">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Total Biaya</label>
                    <input type="text" id="total_biaya" readonly class="block w-full px-4 py-3 border border-gray-300 rounded-lg bg-gray-100 text-gray-900 font-medium">
                    <input type="hidden" name="total_biaya" id="total_biaya_hidden">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Tipe Pembayaran</label>
                    <select name="tipe_pembayaran" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                        <option value="cash">Cash</option>
                        <option value="transfer">Transfer</option>
                    </select>
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <a href="/transaksis" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                    <i class="fas fa-save mr-2"></i>Simpan Transaksi
                </button>
            </div>
        </form>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const mobilSelect = document.getElementById('mobil_id');
            const tanggalSewaInput = document.getElementById('tanggal_sewa');
            const tanggalKembaliInput = document.getElementById('tanggal_kembali');
            const jumlahMobilInput = document.getElementById('jumlah_mobil');
            const jumlahHariDisplay = document.getElementById('jumlah_hari');
            const totalBiayaDisplay = document.getElementById('total_biaya');
            const totalBiayaHidden = document.getElementById('total_biaya_hidden');
            
            function formatRupiah(angka) {
                return 'Rp' + parseInt(angka).toLocaleString('id-ID');
            }
            
            function hitungJumlahHari() {
                if (tanggalSewaInput.value && tanggalKembaliInput.value) {
                    const tanggalSewa = new Date(tanggalSewaInput.value);
                    const tanggalKembali = new Date(tanggalKembaliInput.value);
                    
                    // Hitung selisih hari tanpa memperdulikan urutan tanggal
                    const selisihWaktu = Math.abs(tanggalKembali.getTime() - tanggalSewa.getTime());
                    const selisihHari = Math.ceil(selisihWaktu / (1000 * 3600 * 24)) + 1; // +1 karena termasuk hari sewa
                    
                    if (selisihHari >= 1) {
                        jumlahHariDisplay.value = selisihHari + ' hari';
                        return selisihHari;
                    } else {
                        jumlahHariDisplay.value = '0 hari';
                        return 0;
                    }
                }
                return 0;
            }
            
            function hitungTotalBiaya() {
                const selectedOption = mobilSelect.options[mobilSelect.selectedIndex];
                const hargaPerHari = selectedOption ? selectedOption.getAttribute('data-harga') : 0;
                const jumlahHari = hitungJumlahHari();
                const jumlahMobil = jumlahMobilInput.value || 0;
                
                const totalBiaya = hargaPerHari * jumlahHari * jumlahMobil;
                
                totalBiayaDisplay.value = formatRupiah(totalBiaya);
                totalBiayaHidden.value = totalBiaya;
            }
            
            function updateSemua() {
                hitungJumlahHari();
                hitungTotalBiaya();
            }
            
            tanggalSewaInput.addEventListener('change', updateSemua);
            tanggalKembaliInput.addEventListener('change', updateSemua);
            mobilSelect.addEventListener('change', updateSemua);
            jumlahMobilInput.addEventListener('input', updateSemua);
            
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
            @if(session('success'))
                showNotification('{{ session('success') }}', 'success');
            @endif
            
            @if(session('error'))
                showNotification('{{ session('error') }}', 'error');
            @endif
        });
        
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
        });
    </script>
</x-layout-default>