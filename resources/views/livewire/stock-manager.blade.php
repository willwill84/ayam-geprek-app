<div class="max-w-4xl mx-auto p-6 bg-white dark:bg-zinc-900 text-gray-900 dark:text-zinc-100 rounded-lg shadow-md border border-transparent dark:border-zinc-800 relative">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6 border-b border-gray-200 dark:border-zinc-800 pb-4">
        <h2 class="text-2xl font-bold text-red-600 dark:text-red-400">Manajemen Stok Menu Ayam Geprek</h2>

        <a href="/admin/menu"
            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-gray-700 dark:text-zinc-200 rounded-lg text-sm font-medium transition">
            &larr; Kembali ke Daftar Menu
        </a>
    </div>

    @if ($successMessage)
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-950/60 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-lg">
            {{ $successMessage }}
        </div>
    @endif

    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-700">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 dark:bg-zinc-800 text-left text-gray-700 dark:text-zinc-200">
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Nama Menu</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Harga</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Status Stok</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Aksi / Toggle</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                @forelse($menus as $menu)
                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800/60 transition">
                        <td class="px-4 py-2.5 font-medium text-gray-900 dark:text-zinc-100">{{ $menu->name }}</td>
                        <td class="px-4 py-2.5 text-gray-700 dark:text-zinc-300">
                            Rp {{ number_format($menu->price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @if ($menu->is_active)
                                <span class="px-3 py-1 bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-full text-xs font-semibold">
                                    Tersedia (Ready)
                                </span>
                            @else
                                <span class="px-3 py-1 bg-red-100 dark:bg-red-950 text-red-700 dark:text-red-300 border border-red-200 dark:border-red-800 rounded-full text-xs font-semibold">
                                    Habis (Kosong)
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            <!-- Toggle Button -->
                            <button wire:click="toggleStock({{ $menu->id }})"
                                class="px-4 py-1.5 text-xs font-bold rounded-lg transition {{ $menu->is_active ? 'bg-red-500 hover:bg-red-600 dark:bg-red-600 dark:hover:bg-red-500 text-white' : 'bg-green-500 hover:bg-green-600 dark:bg-green-600 dark:hover:bg-green-500 text-white' }}">
                                {{ $menu->is_active ? 'Set Habis' : 'Set Tersedia' }}
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="px-4 py-6 text-center text-gray-500 dark:text-zinc-400">
                            Belum ada menu terdaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>