<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class OrderDetail extends Component
{
    public $order;

    public function mount($orderId)
    {
        // Ambil data order beserta relasi item dan menu, jika tidak ada kembalikan 404
        $this->order = Order::with('items.menu')->findOrFail($orderId);
    }

    public function updateStatus($newStatus)
    {
        $this->order->status = $newStatus;
        $this->order->save();

        session()->flash('success', 'Status pesanan berhasil diperbarui!');
    }

    public function render()
    {
        return view('livewire.order-detail');
    }
}
