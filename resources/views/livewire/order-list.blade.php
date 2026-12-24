<div class="max-w-4xl mx-auto p-6 bg-white dark:bg-zinc-900 text-gray-900 dark:text-zinc-100 rounded-lg shadow-md border border-transparent dark:border-zinc-800">
    <h2 class="text-2xl font-bold mb-6 text-red-600 dark:text-red-400">Daftar Riwayat Pesanan</h2>

    <!-- Filter Section -->
    <div class="mb-6 space-y-3 bg-gray-50 dark:bg-zinc-800/70 p-4 rounded-lg border border-gray-200 dark:border-zinc-700">
        <!-- Filter Berdasarkan Tanggal / Waktu -->
        <div class="flex flex-wrap gap-2 items-center">
            <span class="text-sm font-semibold text-gray-700 dark:text-zinc-300 mr-2">Waktu:</span>

            <button wire:click="$set('filter', 'today')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'today' ? 'bg-red-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Hari Ini
            </button>

            <button wire:click="$set('filter', 'yesterday')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'yesterday' ? 'bg-red-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Kemarin
            </button>

            <button wire:click="$set('filter', 'week')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'week' ? 'bg-red-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                1 Minggu Terakhir
            </button>

            <button wire:click="$set('filter', 'all')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'all' ? 'bg-red-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Semua Waktu
            </button>
        </div>

        <!-- Filter Berdasarkan Status -->
        <div class="flex flex-wrap gap-2 items-center pt-2 border-t border-gray-200 dark:border-zinc-700">
            <span class="text-sm font-semibold text-gray-700 dark:text-zinc-300 mr-2">Status:</span>

            <button wire:click="$set('statusFilter', 'all')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Semua Status
            </button>

            <button wire:click="$set('statusFilter', 'pending')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'pending' ? 'bg-yellow-500 dark:bg-yellow-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Pending
            </button>

            <button wire:click="$set('statusFilter', 'selesai')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'selesai' ? 'bg-green-600 text-white' : 'bg-gray-200 hover:bg-gray-300 dark:bg-zinc-700 dark:hover:bg-zinc-600 text-gray-700 dark:text-zinc-200' }}">
                Selesai
            </button>
        </div>
    </div>

    <!-- Tabel Daftar Pesanan -->
    <div class="overflow-x-auto rounded-lg border border-gray-200 dark:border-zinc-700">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-100 dark:bg-zinc-800 text-left text-gray-700 dark:text-zinc-200">
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">ID Order</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Waktu Pemesanan</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5">Nama Pelanggan</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Status</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Total Harga</th>
                    <th class="border-b border-gray-200 dark:border-zinc-700 px-4 py-2.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-200 dark:divide-zinc-800">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 dark:hover:bg-zinc-800/60 transition">
                        <td class="px-4 py-2.5 font-semibold text-gray-900 dark:text-zinc-100">#{{ $order->id }}</td>
                        <td class="px-4 py-2.5 text-gray-600 dark:text-zinc-400 text-sm whitespace-nowrap">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="px-4 py-2.5 font-medium text-gray-900 dark:text-zinc-100">
                            {{ $order->customer_name ?? 'Tamu' }}
                        </td>
                        <td class="px-4 py-2.5 text-center">
                            @if ($order->status == 'pending')
                                <span class="px-2.5 py-1 bg-yellow-100 dark:bg-yellow-950 text-yellow-700 dark:text-yellow-300 border border-yellow-200 dark:border-yellow-800 rounded-full text-xs font-semibold capitalize">
                                    Pending
                                </span>
                            @elseif($order->status == 'completed' || $order->status == 'selesai')
                                <span class="px-2.5 py-1 bg-green-100 dark:bg-green-950 text-green-700 dark:text-green-300 border border-green-200 dark:border-green-800 rounded-full text-xs font-semibold capitalize">
                                    Selesai
                                </span>
                            @else
                                <span class="px-2.5 py-1 bg-gray-100 dark:bg-zinc-800 text-gray-700 dark:text-zinc-300 border border-gray-200 dark:border-zinc-700 rounded-full text-xs font-semibold capitalize">
                                    {{ $order->status }}
                                </span>
                            @endif
                        </td>
                        <td class="px-4 py-2.5 font-semibold text-red-600 dark:text-red-400 text-center whitespace-nowrap">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="px-4 py-2.5 text-center whitespace-nowrap">
                            <a href="{{ route('order.detail', $order->id) }}"
                                class="px-3 py-1 bg-blue-600 hover:bg-blue-700 dark:hover:bg-blue-500 text-white text-xs rounded transition font-medium">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-6 text-center text-gray-500 dark:text-zinc-400">
                            Tidak ada riwayat pesanan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>