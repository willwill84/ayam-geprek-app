<div class="max-w-4xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <h2 class="text-2xl font-bold mb-6 text-red-600">Daftar Riwayat Pesanan</h2>

    <!-- Filter Section -->
    <div class="mb-6 space-y-3 bg-gray-50 p-4 rounded-lg border">
        <!-- Filter Berdasarkan Tanggal / Waktu -->
        <div class="flex flex-wrap gap-2 items-center">
            <span class="text-sm font-semibold text-gray-700 mr-2">Waktu:</span>

            <button wire:click="$set('filter', 'today')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'today' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Hari Ini
            </button>

            <button wire:click="$set('filter', 'yesterday')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'yesterday' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Kemarin
            </button>

            <button wire:click="$set('filter', 'week')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'week' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                1 Minggu Terakhir
            </button>

            <button wire:click="$set('filter', 'all')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $filter === 'all' ? 'bg-red-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua Waktu
            </button>
        </div>

        <!-- Filter Berdasarkan Status -->
        <div class="flex flex-wrap gap-2 items-center pt-2 border-t border-gray-200">
            <span class="text-sm font-semibold text-gray-700 mr-2">Status:</span>

            <button wire:click="$set('statusFilter', 'all')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'all' ? 'bg-blue-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Semua Status
            </button>

            <button wire:click="$set('statusFilter', 'pending')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'pending' ? 'bg-yellow-500 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Pending
            </button>

            <button wire:click="$set('statusFilter', 'selesai')"
                class="px-3 py-1.5 text-xs font-semibold rounded-lg transition {{ $statusFilter === 'selesai' ? 'bg-green-600 text-white' : 'bg-gray-200 text-gray-700 hover:bg-gray-300' }}">
                Selesai
            </button>
        </div>
    </div>

    <!-- Tabel Daftar Pesanan -->
    <div class="overflow-x-auto">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 px-4 py-2">ID Order</th>
                    <th class="border border-gray-300 px-4 py-2">Waktu Pemesanan</th>
                    <th class="border border-gray-300 px-4 py-2">Nama Pelanggan</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Status</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Total Harga</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2 font-semibold">#{{ $order->id }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-gray-600 text-sm">
                            {{ $order->created_at->format('d M Y, H:i') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 font-medium">{{ $order->customer_name ?? 'Tamu' }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            @if ($order->status == 'pending')
                                <span
                                    class="px-2.5 py-1 bg-yellow-100 text-yellow-700 rounded-full text-xs font-semibold capitalize">Pending</span>
                            @elseif($order->status == 'completed' || $order->status == 'selesai')
                                <span
                                    class="px-2.5 py-1 bg-green-100 text-green-700 rounded-full text-xs font-semibold capitalize">Selesai</span>
                            @else
                                <span
                                    class="px-2.5 py-1 bg-gray-100 text-gray-700 rounded-full text-xs font-semibold capitalize">{{ $order->status }}</span>
                            @endif
                        </td>
                        <td class="border border-gray-300 px-4 py-2 font-semibold text-red-600">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center">
                            <a href="{{ route('order.detail', $order->id) }}"
                                class="px-3 py-1 bg-blue-600 text-white text-xs rounded hover:bg-blue-700 transition font-medium">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="border border-gray-300 px-4 py-6 text-center text-gray-500">
                            Tidak ada riwayat pesanan yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
