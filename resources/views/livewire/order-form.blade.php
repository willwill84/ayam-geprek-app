<div class="max-w-2xl mx-auto p-6 bg-white dark:bg-zinc-900 rounded-xl shadow-md border border-zinc-200 dark:border-zinc-700 relative">
    <h2 class="text-2xl font-bold mb-6 text-red-600 dark:text-red-500">Halaman Checkout Pesanan</h2>

    @if ($successMessage)
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-400 border border-green-200 dark:border-green-800 rounded-lg">
            {{ $successMessage }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="mb-4 p-4 bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-400 border border-red-200 dark:border-red-800 rounded-lg">
            {{ session('error') }}
        </div>
    @endif

    <div class="mb-6 flex justify-between items-center">
        <span class="font-semibold text-zinc-700 dark:text-zinc-200">Daftar Item di Keranjang:</span>
        <button wire:click="openModal"
            class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition flex items-center space-x-2">
            <span>+ Add Item</span>
        </button>
    </div>

    <div class="space-y-4 mb-6">
        @forelse($cart as $cartKey => $item)
            <div class="flex items-center justify-between p-4 border border-zinc-200 dark:border-zinc-700 rounded-lg bg-zinc-50 dark:bg-zinc-800/60">
                <div class="space-y-1">
                    <div class="flex items-center space-x-2">
                        <h3 class="font-semibold text-lg text-zinc-900 dark:text-zinc-100">{{ $item['name'] }}</h3>
                        <button wire:click="openEditModal('{{ $cartKey }}')"
                            class="text-xs px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600 transition font-medium">
                            Edit
                        </button>
                    </div>
                    <p class="text-zinc-600 dark:text-zinc-300">Rp {{ number_format($item['price'], 0, ',', '.') }}</p>

                    <div class="text-sm text-zinc-500 dark:text-zinc-400 font-medium space-y-0.5">
                        @if ($item['has_sambal_options'])
                            <div>Jenis Sambal: <span class="text-red-600 dark:text-red-400 capitalize font-semibold">{{ $item['sambal_type'] }}</span></div>
                        @endif

                        @if ($item['has_lalapan_options'])
                            <div>Lalapan: <span class="text-green-600 dark:text-green-400 capitalize font-semibold">
                                @if ($item['lalapan_type'] == 'kol_dan_timun')
                                    Kol dan Timun
                                @elseif($item['lalapan_type'] == 'kol_saja')
                                    Kol Saja
                                @elseif($item['lalapan_type'] == 'timun_saja')
                                    Timun Saja
                                @endif
                            </span></div>
                        @endif
                    </div>
                </div>

                <div class="flex items-center space-x-3">
                    <button wire:click="decrement('{{ $cartKey }}')"
                        class="px-3 py-1 bg-red-500 text-white rounded hover:bg-red-600 font-bold">-</button>
                    <span class="w-8 text-center font-bold text-zinc-900 dark:text-zinc-100">{{ $item['quantity'] }}</span>
                    <button wire:click="increment('{{ $cartKey }}')"
                        class="px-3 py-1 bg-green-500 text-white rounded hover:bg-green-600 font-bold">+</button>
                </div>
            </div>
        @empty
            <p class="text-zinc-500 dark:text-zinc-400 text-center py-4 border border-dashed border-zinc-300 dark:border-zinc-700 rounded-lg">
                Keranjang masih kosong. Silakan klik tombol "+ Add Item".
            </p>
        @endforelse
    </div>

    <div class="border-t border-zinc-200 dark:border-zinc-700 pt-4 mb-6">
        <div class="flex justify-between text-xl font-bold text-zinc-900 dark:text-zinc-100">
            <span>Total Harga:</span>
            <span class="text-red-600 dark:text-red-500">Rp {{ number_format($this->total, 0, ',', '.') }}</span>
        </div>
    </div>

    <div class="mb-4">
        <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Nama Pemesan:</label>
        <input type="text" wire:model="customerName"
            class="w-full px-4 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-300 dark:border-zinc-600 rounded-lg placeholder-zinc-400 dark:placeholder-zinc-500 focus:outline-none focus:ring-2 focus:ring-red-500"
            placeholder="Masukkan nama Anda...">
        @error('customerName')
            <span class="text-red-500 dark:text-red-400 text-sm">{{ $message }}</span>
        @enderror
    </div>

    <button wire:click="checkout"
        class="w-full py-3 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition">
        Proses Pesanan (Checkout)
    </button>
    @if ($showModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-zinc-200 dark:border-zinc-700 pb-2">
                    <h3 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Tambah Menu</h3>
                    <button wire:click="closeModal" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 font-bold text-xl">&times;</button>
                </div>

                <div class="mb-4">
                    <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Pilih Menu:</label>
                    <select wire:model.live="selectedMenuId"
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-300 dark:border-zinc-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @foreach ($allMenus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>

                @php $currentSelectedMenu = $allMenus->find($selectedMenuId); @endphp

                @if ($currentSelectedMenu)
                    @if ($currentSelectedMenu->has_sambal_options)
                        <div class="mb-4">
                            <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Jenis Sambal:</label>
                            <div class="flex space-x-6 text-zinc-700 dark:text-zinc-300">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="selectedSambalType" value="pisah" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Sambal Pisah</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="selectedSambalType" value="campur" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Sambal Campur</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    @if ($currentSelectedMenu->has_lalapan_options)
                        <div class="mb-6">
                            <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Opsi Lalapan:</label>
                            <div class="space-y-2 text-zinc-700 dark:text-zinc-300">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="selectedLalapanType" value="kol_dan_timun" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Kol dan Timun</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="selectedLalapanType" value="kol_saja" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Kol Saja</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="selectedLalapanType" value="timun_saja" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Timun Saja</span>
                                </label>
                            </div>
                        </div>
                    @endif
                @endif

                <div class="flex justify-end space-x-3 pt-3 border-t border-zinc-200 dark:border-zinc-700">
                    <button wire:click="closeModal" class="px-4 py-2 bg-zinc-200 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-200 rounded-lg hover:bg-zinc-300 dark:hover:bg-zinc-600 transition">Batal</button>
                    <button wire:click="addToCartFromModal" class="px-4 py-2 bg-red-600 text-white font-medium rounded-lg hover:bg-red-700 transition">Masukkan Keranjang</button>
                </div>
            </div>
        </div>
    @endif
    @if ($showEditModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs">
            <div class="bg-white dark:bg-zinc-900 border border-zinc-200 dark:border-zinc-700 rounded-xl max-w-md w-full p-6 shadow-xl relative max-h-[90vh] overflow-y-auto">
                <div class="flex justify-between items-center mb-4 border-b border-zinc-200 dark:border-zinc-700 pb-2">
                    <h3 class="text-xl font-bold text-zinc-800 dark:text-zinc-100">Edit Item Pesanan</h3>
                    <button wire:click="closeEditModal" class="text-zinc-500 dark:text-zinc-400 hover:text-zinc-700 dark:hover:text-zinc-200 font-bold text-xl">&times;</button>
                </div>

                <div class="mb-4">
                    <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Pilih Menu:</label>
                    <select wire:model.live="editMenuId"
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-300 dark:border-zinc-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                        @foreach ($allMenus as $menu)
                            <option value="{{ $menu->id }}">{{ $menu->name }} (Rp {{ number_format($menu->price, 0, ',', '.') }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-4">
                    <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Quantity:</label>
                    <input type="number" min="1" wire:model="editQuantity"
                        class="w-full px-3 py-2 bg-white dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100 border border-zinc-300 dark:border-zinc-600 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500">
                </div>

                @php $currentEditMenu = $allMenus->find($editMenuId); @endphp

                @if ($currentEditMenu)
                    @if ($currentEditMenu->has_sambal_options)
                        <div class="mb-4">
                            <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Jenis Sambal:</label>
                            <div class="flex space-x-6 text-zinc-700 dark:text-zinc-300">
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="editSambalType" value="pisah" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Sambal Pisah</span>
                                </label>
                                <label class="inline-flex items-center cursor-pointer">
                                    <input type="radio" wire:model="editSambalType" value="campur" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Sambal Campur</span>
                                </label>
                            </div>
                        </div>
                    @endif

                    @if ($currentEditMenu->has_lalapan_options)
                        <div class="mb-6">
                            <label class="block text-zinc-700 dark:text-zinc-200 font-medium mb-2">Opsi Lalapan:</label>
                            <div class="space-y-2 text-zinc-700 dark:text-zinc-300">
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="editLalapanType" value="kol_dan_timun" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Kol dan Timun</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="editLalapanType" value="kol_saja" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Kol Saja</span>
                                </label>
                                <label class="flex items-center cursor-pointer">
                                    <input type="radio" wire:model="editLalapanType" value="timun_saja" class="text-red-600 focus:ring-red-500 dark:bg-zinc-800 dark:border-zinc-600">
                                    <span class="ml-2">Timun Saja</span>
                                </label>
                            </div>
                        </div>
                    @endif
                @endif

                <div class="flex justify-end space-x-3 pt-3 border-t border-zinc-200 dark:border-zinc-700">
                    <button wire:click="closeEditModal" class="px-4 py-2 bg-zinc-200 dark:bg-zinc-700 text-zinc-700 dark:text-zinc-200 rounded-lg hover:bg-zinc-300 dark:hover:bg-zinc-600 transition">Batal</button>
                    <button wire:click="updateCartItem" class="px-4 py-2 bg-blue-600 text-white font-medium rounded-lg hover:bg-blue-700 transition">Simpan Perubahan</button>
                </div>
            </div>
        </div>
    @endif
</div>
