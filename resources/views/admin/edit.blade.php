<x-layout-default title="Edit Admin">
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-900">Edit Admin</h1>
        <p class="mt-1 text-sm text-gray-500">Ubah informasi pengguna</p>
    </div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
        <form action="/admins/{{ $admin->id }}" method="POST" class="px-6 py-6 space-y-6">
            @csrf
            @method('PUT')
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama</label>
                    <input type="text" name="name" value="{{ $admin->name }}" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email</label>
                    <input type="email" name="email" value="{{ $admin->email }}" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role</label>
                    <select name="role" required class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                        <option value="">Pilih Role</option>
                        <option value="admin" {{ $admin->role == 'admin' ? 'selected' : '' }}>Admin</option>
                        <option value="kasir" {{ $admin->role == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        <option value="pelanggan" {{ $admin->role == 'pelanggan' ? 'selected' : '' }}>Pelanggan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password (Kosongkan jika tidak ingin mengganti)</label>
                    <input type="password" name="password" minlength="6" class="block w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition duration-300">
                </div>
            </div>
            
            <div class="flex justify-end space-x-3 pt-4">
                <a href="/admins" class="px-4 py-2 border border-gray-300 rounded-lg text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300">
                    Batal
                </a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition duration-300 shadow-sm">
                    <i class="fas fa-save mr-2"></i>Update Admin
                </button>
            </div>
        </form>
    </div>
</x-layout-default>