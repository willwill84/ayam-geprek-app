<div class="max-w-3xl mx-auto p-6 bg-white dark:bg-zinc-900 text-gray-900 dark:text-zinc-100 rounded-lg shadow-md border border-transparent dark:border-zinc-800">
    <div class="flex flex-wrap justify-between items-center gap-3 mb-6 border-b border-gray-200 dark:border-zinc-800 pb-4">
        <div>
            <h2 class="text-2xl font-bold text-red-600 dark:text-red-400">Detail Pesanan #{{ $order->id }}</h2>
            <p class="text-gray-500 dark:text-zinc-400 text-sm">Waktu Pesan: {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div>
            <a href="{{ route('order.list') }}"
                class="px-4 py-2 bg-gray-200 hover:bg-gray-300 dark:bg-zinc-800 dark:hover:bg-zinc-700 text-gray-700 dark:text-zinc-200 rounded-lg text-sm font-medium transition">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 dark:bg-green-950/60 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Informasi Pelanggan & Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 bg-gray-50 dark:bg-zinc-800/70 p-4 rounded-lg border border-gray-200 dark:border-zinc-700">
        <div>
            <span class="text-gray-500 dark:text-zinc-400 text-sm block">Nama Pelanggan:</span>
            <span class="text-lg font-bold text-gray-800 dark:text-zinc-100">{{ $order->customer_name ?? 'Tamu' }}</span>
        </div>
        <div>
            <span class="text-gray-500 dark:text-zinc-400 text-sm block">Status Pesanan:</span>
            <div class="flex flex-wrap items-center gap-2 mt-1">
                <span
                    class="px-3 py-1 rounded-full text-xs font-semibold capitalize border
                    {{ $order->status == 'pending' ? 'bg-yellow-100 dark:bg-yellow-950 text-yellow-700 dark:text-yellow-300 border-yellow-200 dark:border-yellow-800' : 'bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border-green-200 dark:border-green-800' }}">
                    {{ $order->status }}
                </span>

                <!-- Tombol Ubah Status Cepat -->
                <div class="flex items-center gap-1">
                    @if ($order->status != 'pending')
                        <button wire:click="updateStatus('pending')"
                            class="text-xs px-2.5 py-1 bg-yellow-500 hover:bg-yellow-600 dark:bg-yellow-600 dark:hover:bg-yellow-500 text-white rounded transition">
                            Set Pending
                        </button>
                    @endif
                    @if ($order->status != 'selesai')
                        <button wire:click="updateStatus('selesai')"
                            class="text-xs px-2.5 py-1 bg-green-600 hover:bg-green-700 dark:hover:bg-green-500 text-white rounded transition">
                            Set Selesai
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Item yang Dipesan -->
    <h3 class="font-semibold text-lg mb-3 text-gray-800 dark:text-zinc-100">Item Pesanan</h3>
    <div class="overflow-x-auto mb-6 rounded-lg border border-gray-200 dark:border-zinc-700">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 dark:bg-zinc-800 text-left text-gray-700 dark:text-zinc-200">
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Menu</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Variasi Pilihan</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Qty</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                @foreach ($order->items as $item)
                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800/60 transition">
                        <td class="px-4 py-2.5">
                            <div class="font-semibold text-gray-900 dark:text-zinc-100">{{ $item->menu->name ?? 'Menu Dihapus' }}</div>
                            <div class="text-xs text-gray-500 dark:text-zinc-400">
                                Rp {{ number_format($item->subtotal / max($item->quantity, 1), 0, ',', '.') }} / porsi
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-sm text-center">
                            <div class="space-y-0.5 text-gray-700 dark:text-zinc-300">
                                @if ($item->sambal_type && $item->sambal_type != 'none')
                                    <div>
                                        Sambal:
                                        <span class="font-semibold text-red-600 dark:text-red-400 capitalize">
                                            {{ str_replace('_', ' ', $item->sambal_type) }}
                                        </span>
                                    </div>
                                @endif
                                @if ($item->lalapan_type && $item->lalapan_type != 'none')
                                    <div>
                                        Lalapan:
                                        <span class="font-semibold text-green-600 dark:text-green-400 capitalize">
                                            @if ($item->lalapan_type == 'kol_dan_timun')
                                                Kol & Timun
                                            @elseif($item->lalapan_type == 'kol_saja')
                                                Kol Saja
                                            @elseif($item->lalapan_type == 'timun_saja')
                                                Timun Saja
                                            @else
                                                {{ str_replace('_', ' ', $item->lalapan_type) }}
                                            @endif
                                        </span>
                                    </div>
                                @endif
                                @if ((!$item->sambal_type || $item->sambal_type == 'none') && (!$item->lalapan_type || $item->lalapan_type == 'none'))
                                    <span class="text-gray-400 dark:text-zinc-500">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="px-4 py-2.5 text-center font-bold text-gray-900 dark:text-zinc-100">{{ $item->quantity }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold text-red-600 dark:text-red-400 whitespace-nowrap">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total Keseluruhan -->
    <div class="flex justify-between items-center border-t border-gray-200 dark:border-zinc-800 pt-4">
        <span class="text-xl font-bold text-gray-700 dark:text-zinc-200">Total Harga:</span>
        <span class="text-2xl font-bold text-red-600 dark:text-red-400">
            Rp {{ number_format($order->total_price, 0, ',', '.') }}
        </span>
    </div>
</div>