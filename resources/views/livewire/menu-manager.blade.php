<div class="max-w-4xl mx-auto p-6 bg-white dark:bg-zinc-900 text-gray-900 dark:text-zinc-100 rounded-lg shadow-md border border-transparent dark:border-zinc-800 relative">
    <h2 class="text-2xl font-bold mb-6 text-red-600 dark:text-red-400">Manajemen Menu Ayam Geprek</h2>

    @if ($successMessage)
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-950/60 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-lg">
            {{ $successMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="mb-4 p-4 bg-red-100 dark:bg-red-950/60 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800 rounded-lg flex items-start space-x-2">
            <span class="font-bold">⚠️ Perhatian:</span>
            <span>{{ $errorMessage }}</span>
        </div>
    @endif

    <!-- Tombol Navigasi Stok & Tambah Menu Baru -->
    <div class="mb-6 flex flex-wrap justify-between items-center gap-3">
        <!-- Link Dinamis Manajemen Stok -->
        <a href="/admin/stok"
            class="px-4 py-2 rounded-lg font-medium transition flex items-center space-x-2
            {{ $this->outCount > 0 ? 'bg-orange-500 hover:bg-orange-600 dark:bg-orange-600 dark:hover:bg-orange-500 text-white animate-pulse' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-gray-700 dark:text-zinc-200' }}">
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
            class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-600 dark:hover:bg-red-500 text-white font-medium rounded-lg transition flex items-center space-x-2">
            <span>+ Tambah Menu Baru</span>
        </button>
    </div>

    <!-- Tabel Daftar Menu -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-700">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 dark:bg-zinc-800 text-left text-gray-700 dark:text-zinc-200">
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Nama Menu</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Harga</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Status Stok</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Opsi Sambal</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Opsi Lalapan</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                @forelse($menus as $menu)
                    @php $isOut = ! $menu->is_active; @endphp
                    <tr class="transition {{ $isOut ? 'bg-red-50/80 dark:bg-red-950/35 hover:bg-red-100/70 dark:hover:bg-red-950/50' : 'hover:bg-gray-50 dark:hover:bg-zinc-800/60' }}">
                        <td class="px-4 py-2.5 {{ $isOut ? 'border-l-4 border-l-red-500 dark:border-l-red-500' : '' }}">
                            <span class="font-medium {{ $isOut ? 'text-red-900 dark:text-red-200 line-through decoration-red-500/70' : 'text-gray-900 dark:text-zinc-100' }}">
                                {{ $menu->name }}
                            </span>
                        </td>
                        <td class="px-4 py-2.5 whitespace-nowrap {{ $isOut ? 'text-red-700/80 dark:text-red-300/70' : 'text-gray-700 dark:text-zinc-300' }}">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2.5 text-center whitespace-nowrap">
                            @if ($menu->is_active)
                                <span class="px-2.5 py-1 bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-full text-xs font-semibold">
                                    Tersedia
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-red-100 dark:bg-red-950 text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 rounded-full text-xs font-semibold">
                                    Habis
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @if ($menu->has_sambal_options)
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded text-xs font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2 py-1 bg-gray-200 dark:bg-zinc-800 text-gray-600 dark:text-zinc-400 rounded text-xs">
                                    Tidak
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @if ($menu->has_lalapan_options)
                                <span class="px-2 py-1 bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded text-xs font-semibold">
                                    Aktif
                                </span>
                            @else
                                <span class="px-2 py-1 bg-gray-200 dark:bg-zinc-800 text-gray-600 dark:text-zinc-400 rounded text-xs">
                                    Tidak
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-center space-x-1 whitespace-nowrap">
                            <button wire:click="openEditMenuModal({{ $menu->id }})"
                                class="px-3 py-1 bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-600 dark:hover:bg-yellow-500 text-white text-xs rounded transition font-medium">
                                Edit
                            </button>
                            <button wire:click="deleteMenu({{ $menu->id }})"
                                wire:confirm="Yakin ingin menghapus menu ini?"
                                class="px-3 py-1 bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500 text-white text-xs rounded transition">
                                Hapus
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-zinc-400">
                            Belum ada menu yang ditambahkan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- ===== MODAL TAMBAH MENU BARU ===== -->
    @if ($showCreateModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 dark:bg-black/80 p-4">
            <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-lg max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-gray-200 dark:border-zinc-800 pb-2">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-zinc-100">Tambah Menu Baru</h3>
                    <button wire:click="closeCreateModal"
                        class="text-gray-500 hover:text-gray-700 dark:text-zinc-400 dark:hover:text-zinc-200 font-bold text-xl">&times;</button>
                </div>

                <form wire:submit.prevent="saveMenu" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 dark:text-zinc-300 font-medium mb-1">Nama Menu:</label>
                        <input type="text" wire:model="name"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-gray-900 dark:text-zinc-100 placeholder-gray-400 dark:placeholder-zinc-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Contoh: Paket Ayam Geprek Spesial">
                        @error('name')
                            <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-zinc-300 font-medium mb-1">Harga (Rp):</label>
                        <input type="number" wire:model="price"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-gray-900 dark:text-zinc-100 placeholder-gray-400 dark:placeholder-zinc-500 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500"
                            placeholder="Contoh: 20000">
                        @error('price')
                            <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2 pt-2">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="has_sambal_options"
                                class="rounded border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 dark:text-zinc-300 font-medium">Aktifkan Opsi Sambal (Pisah / Campur)</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="has_lalapan_options"
                                class="rounded border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 dark:text-zinc-300 font-medium">Aktifkan Opsi Lalapan (Kol & Timun)</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-3 border-t border-gray-200 dark:border-zinc-800">
                        <button type="button" wire:click="closeCreateModal"
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-red-600 hover:bg-red-700 dark:bg-red-600 dark:hover:bg-red-500 text-white font-medium rounded-lg transition">
                            Simpan Menu
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif

    <!-- ===== MODAL EDIT MENU ===== -->
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 dark:bg-black/80 p-4">
            <div class="bg-white dark:bg-zinc-900 border border-gray-200 dark:border-zinc-700 rounded-lg max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-gray-200 dark:border-zinc-800 pb-2">
                    <h3 class="text-xl font-bold text-gray-800 dark:text-zinc-100">Edit Menu</h3>
                    <button wire:click="closeEditMenuModal"
                        class="text-gray-500 hover:text-gray-700 dark:text-zinc-400 dark:hover:text-zinc-200 font-bold text-xl">&times;</button>
                </div>

                <form wire:submit.prevent="updateMenu" class="space-y-4">
                    <div>
                        <label class="block text-gray-700 dark:text-zinc-300 font-medium mb-1">Nama Menu:</label>
                        <input type="text" wire:model="editName"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-gray-900 dark:text-zinc-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @error('editName')
                            <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-zinc-300 font-medium mb-1">Harga (Rp):</label>
                        <input type="number" wire:model="editPrice"
                            class="w-full px-3 py-2 border border-gray-300 dark:border-zinc-700 bg-white dark:bg-zinc-800 text-gray-900 dark:text-zinc-100 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @error('editPrice')
                            <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="space-y-2 pt-2">
                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="editHasSambalOptions"
                                class="rounded border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 dark:text-zinc-300 font-medium">Aktifkan Opsi Sambal (Pisah / Campur)</span>
                        </label>

                        <label class="flex items-center space-x-2 cursor-pointer">
                            <input type="checkbox" wire:model="editHasLalapanOptions"
                                class="rounded border-gray-300 dark:border-zinc-600 bg-white dark:bg-zinc-800 text-red-600 focus:ring-red-500 w-5 h-5">
                            <span class="text-gray-700 dark:text-zinc-300 font-medium">Aktifkan Opsi Lalapan (Kol & Timun)</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-3 border-t border-gray-200 dark:border-zinc-800">
                        <button type="button" wire:click="closeEditMenuModal"
                            class="px-4 py-2 bg-gray-300 hover:bg-gray-400 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200 rounded-lg transition">
                            Batal
                        </button>
                        <button type="submit"
                            class="px-4 py-2 bg-blue-600 hover:bg-blue-700 dark:bg-blue-600 dark:hover:bg-blue-500 text-white font-medium rounded-lg transition">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>