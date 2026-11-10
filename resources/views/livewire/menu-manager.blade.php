<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md relative">
    <h2 class="text-2xl font-bold mb-6 text-red-600">Manajemen Menu Ayam Geprek</h2>

    @if ($successMessage)
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ $successMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg flex items-start space-x-2">
            <span class="font-bold">⚠️ Perhatian:</span>
            <span>{{ $errorMessage }}</span>
        </div>
    @endif

    <!-- Tombol Navigasi Stok & Tambah Menu Baru -->
    <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
        <!-- Link Dinamis Manajemen Stok -->
        <a href="/admin/stok"
            class="px-4 py-2 rounded-lg font-medium transition flex items-center space-x-2
            {{ $this->outCount > 0 ? 'bg-orange-500 text-white hover:bg-orange-600 animate-pulse' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
            <span>
                @if ($this->outCount > 0)
                    ⚠️ Atur stok Habis ({{ $this->outCount }})
                @else
                    ✅ Semua menu Tersedia
                @endif
            </span>
        </a>

        <!-- Tombol Tambah Menu -->
        <button wire:click="openCreateModal"
            class="px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition flex items-center space-x-2">
            <span>+ Tambah Menu Baru</span>
        </button>
    </div>

    <!-- Tabel Daftar Menu (Sama seperti sebelumnya) -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 px-4 py-2">Nama Menu</th>
                    <th class="border border-gray-300 px-4 py-2">Harga</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Opsi Sambal</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Opsi Lalapan</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2 font-medium">{{ $menu->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($menu->has_sambal_options)
                                <span
                                    class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-semibold">Aktif</span>
                            @else
                                <span class="px-2 py-1 bg-gray-200 text-gray-600 rounded text-xs">Tidak</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($menu->has_lalapan_options)
                                <span
                                    class="px-2 py-1 bg-green-100 text-green-700 rounded text-xs font-semibold">Aktif</span>
                            @else
                                <span class="px-2 py-1 bg-gray-200 text-gray-600 rounded text-xs">Tidak</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center space-x-1">
                            <button wire:click="openEditMenuModal({{ $menu->id }})"
                                class="px-3 py-1 bg-yellow-500 text-white text-xs rounded hover:bg-yellow-600 transition font-medium">
                                Edit
                            </button>
                            <button wire:click="deleteMenu({{ $menu->id }})"
                                wire:confirm="Yakin ingin menghapus menu ini?"
                                class="px-3 py-1 bg-red-500 text-white text-xs rounded hover:bg-red-600 transition">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="border border-gray-300 px-4 py-4 text-center text-gray-500">Belum ada
                            menu yang ditambahkan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ===== MODAL TAMBAH MENU BARU ===== -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-xl font-bold text-gray-800">Tambah Menu Baru</h3>
                    <button wire:click="closeCreateModal"
                        class="text-gray-500 hover:text-gray-700 font-bold text-xl">&times;</button>
                </div>

                <form wire:submit.prevent="saveMenu" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nama Menu:</label>
                        <input type="text" wire:model="name"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Contoh: Paket Ayam Geprek Spesial">
                        @error('name')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Harga (Rp):</label>
                        <input type="number" wire:model="price"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Contoh: 20000">
                        @error('price')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2 pt-2">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" wire:model="has_sambal_options"
                                class="rounded text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 font-medium">Aktifkan Opsi Sambal (Pisah / Campur)</span>
                        </label>

                        <label class="flex items-center space-x-2">
                            <input type="checkbox" wire:model="has_lalapan_options"
                                class="rounded text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 font-medium">Aktifkan Opsi Lalapan (Kol & Timun)</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-3 border-t">
                        <button type="button" wire:click="closeCreateModal"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition">Simpan
                            Menu</button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ===== MODAL EDIT MENU ===== -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="bg-white rounded-lg max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b pb-2">
                    <h3 class="text-xl font-bold text-gray-800">Edit Menu</h3>
                    <button wire:click="closeEditMenuModal"
                        class="text-gray-500 hover:text-gray-700 font-bold text-xl">&times;</button>
                </div>

                <form wire:submit.prevent="updateMenu" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Nama Menu:</label>
                        <input type="text" wire:model="editName"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @error('editName')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 font-medium mb-1">Harga (Rp):</label>
                        <input type="number" wire:model="editPrice"
                            class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @error('editName')
                            <span class="text-red-500 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2 pt-2">
                        <label class="flex items-center space-x-2">
                            <input type="checkbox" wire:model="editHasSambalOptions"
                                class="rounded text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 font-medium">Aktifkan Opsi Sambal (Pisah / Campur)</span>
                        </label>

                        <label class="flex items-center space-x-2">
                            <input type="checkbox" wire:model="editHasLalapanOptions"
                                class="rounded text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 font-medium">Aktifkan Opsi Lalapan (Kol & Timun)</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-3 border-t">
                        <button type="button" wire:click="closeEditMenuModal"
                            class="px-4 py-2 bg-gray-300 text-gray-700 rounded-lg hover:bg-gray-400 transition">Batal</button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">Simpan
                            Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>
