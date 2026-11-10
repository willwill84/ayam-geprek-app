<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Carbon\Carbon;

class OrderList extends Component
{
    // State untuk filter waktu & status
    public $filter = 'all';        // Pilihan waktu: all, today, yesterday, week
    public $statusFilter = 'all';  // Pilihan status: all, pending, selesai

    public function render()
    {
        $query = Order::query();

        // Filter berdasarkan waktu
        if ($this->filter === 'today') {
            $query->whereDate('created_at', Carbon::today());
        } elseif ($this->filter === 'yesterday') {
            $query->whereDate('created_at', Carbon::yesterday());
        } elseif ($this->filter === 'week') {
            $query->where('created_at', '>=', Carbon::now()->subDays(7));
        }

        // Filter berdasarkan status
        if ($this->statusFilter !== 'all') {
            $query->where('status', $this->statusFilter);
        }

        // Urutkan dari yang terbaru
        $orders = $query->orderBy('created_at', 'desc')->get();

        return view('livewire.order-list', [
            'orders' => $orders
        ]);
    }
}
