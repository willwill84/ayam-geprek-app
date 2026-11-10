<div class="max-w-3xl mx-auto p-6 bg-white rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-6 border-b pb-4">
        <div>
            <h2 class="text-2xl font-bold text-red-600">Detail Pesanan #{{ $order->id }}</h2>
            <p class="text-gray-500 text-sm">Waktu Pesan: {{ $order->created_at->format('d M Y, H:i') }}</p>
        </div>
        <div>
            <a href="{{ route('order.list') }}"
                class="px-4 py-2 bg-gray-200 text-gray-700 rounded-lg text-sm font-medium hover:bg-gray-300 transition">
                &larr; Kembali ke Daftar
            </a>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
            {{ session('success') }}
        </div>
    @endif

    <!-- Informasi Pelanggan & Status -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6 bg-gray-50 p-4 rounded-lg border">
        <div>
            <span class="text-gray-500 text-sm block">Nama Pelanggan:</span>
            <span class="text-lg font-bold text-gray-800">{{ $order->customer_name ?? 'Tamu' }}</span>
        </div>
        <div>
            <span class="text-gray-500 text-sm block">Status Pesanan:</span>
            <div class="flex items-center space-x-2 mt-1">
                <span
                    class="px-3 py-1 rounded-full text-xs font-semibold capitalize
                    {{ $order->status == 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700' }}">
                    {{ $order->status }}
                </span>

                <!-- Tombol Ubah Status Cepat -->
                <div class="space-x-1">
                    @if ($order->status != 'pending')
                        <button wire:click="updateStatus('pending')"
                            class="text-xs px-2 py-1 bg-yellow-500 text-white rounded hover:bg-yellow-600">Set
                            Pending</button>
                    @endif
                    @if ($order->status != 'selesai')
                        <button wire:click="updateStatus('selesai')"
                            class="text-xs px-2 py-1 bg-green-600 text-white rounded hover:bg-green-700">Set
                            Selesai</button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Tabel Daftar Item yang Dipesan -->
    <h3 class="font-semibold text-lg mb-3 text-gray-800">Item Pesanan</h3>
    <div class="overflow-x-auto mb-6">
        <table class="w-full border-collapse border border-gray-200">
            <thead>
                <tr class="bg-gray-100 text-left">
                    <th class="border border-gray-300 px-4 py-2">Menu</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Variasi Pilihan</th>
                    <th class="border border-gray-300 px-4 py-2 text-center">Qty</th>
                    <th class="border border-gray-300 px-4 py-2 text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($order->items as $item)
                    <tr class="hover:bg-gray-50">
                        <td class="border border-gray-300 px-4 py-2">
                            <div class="font-semibold">{{ $item->menu->name ?? 'Menu Dihapus' }}</div>
                            <div class="text-xs text-gray-500">Rp
                                {{ number_format($item->subtotal / max($item->quantity, 1), 0, ',', '.') }} / porsi
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-sm text-center">
                            <div class="space-y-0.5">
                                @if ($item->sambal_type)
                                    <div>Sambal: <span
                                            class="font-semibold text-red-600 capitalize">{{ $item->sambal_type }}</span>
                                    </div>
                                @endif
                                @if ($item->lalapan_type)
                                    <div>Lalapan: <span class="font-semibold text-green-600 capitalize">
                                            @if ($item->lalapan_type == 'kol_dan_timun')
                                                Kol & Timun
                                            @elseif($item->lalapan_type == 'kol_saja')
                                                Kol Saja
                                            @elseif($item->lalapan_type == 'timun_saja')
                                                Timun Saja
                                            @endif
                                        </span></div>
                                @endif
                                @if (!$item->sambal_type && !$item->lalapan_type)
                                    <span class="text-gray-400">-</span>
                                @endif
                            </div>
                        </td>
                        <td class="border border-gray-300 px-4 py-2 text-center font-bold">{{ $item->quantity }}</td>
                        <td class="border border-gray-300 px-4 py-2 text-right font-semibold text-red-600">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Total Keseluruhan -->
    <div class="flex justify-between items-center border-t pt-4">
        <span class="text-xl font-bold text-gray-700">Total Harga:</span>
        <span class="text-2xl font-bold text-red-600">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
    </div>
</div>
