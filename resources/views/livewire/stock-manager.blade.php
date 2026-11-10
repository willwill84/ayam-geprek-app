<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md relative">
    <h2 class="text-2xl font-bold mb-6 text-red-600">Manajemen Stok Menu Ayam Geprek</h2>

    @if ($successMessage)
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ $successMessage }}
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 px-4 py-2">Nama Menu</th>
                    <th class="border border-gray-300 px-4 py-2">Harga</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Status Stok</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi / Toggle</th>
                </tr>
            </thead>
            <tbody>
                @forelse($menus as $menu)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2 font-medium">{{ $menu->name }}</td>
                        <td class="border border-gray-300 px-4 py-2">Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($menu->is_active)
                                <span
                                    class="px-3 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold">Tersedia
                                    (Ready)</span>
                            @else
                                <span class="px-3 py-1 bg-red-100 text-red-700 rounded-full text-xs font-semibold">Habis
                                    (Kosong)</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <!-- Toggle Button -->
                            <button wire:click="toggleStock({{ $menu->id }})"
                                class="px-4 py-1.5 text-xs font-bold rounded-lg transition {{ $menu->is_active ? 'bg-red-500 text-white hover:bg-red-600' : 'bg-green-500 text-white hover:bg-green-600' }}">
                                {{ $menu->is_active ? 'Set Habis' : 'Set Tersedia' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="border border-gray-300 px-4 py-4 text-center text-gray-500">Belum ada
                            menu terdaftar.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
