<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Menu;
use App\Models\Order;
use App\Models\OrderItem;

class OrderForm extends Component
{
    public $allMenus;
    public $cart = [];
    public $customerName = '';
    public $successMessage = '';

    // State untuk Modal Add Item
    public $showModal = false;
    public $selectedMenuId = null;
    public $selectedSambalType = 'campur';
    public $selectedLalapanType = 'kol_dan_timun';

    // State untuk Modal Edit Item
    public $showEditModal = false;
    public $editingCartKey = null;
    public $editMenuId = null;
    public $editQuantity = 1;
    public $editSambalType = 'campur';
    public $editLalapanType = 'kol_dan_timun';

    public function mount()
    {
        $this->allMenus = Menu::where('is_active', true)->get();

        // Inisialisasi awal pesanan default Anda
        // $paketMenu = $this->allMenus->where('has_sambal_options', true)->first();
        // $regularMenu = $this->allMenus->where('has_sambal_options', false)->first();

        // if ($paketMenu) {
        //     $this->cart[$paketMenu->id . '-pisah-kol_dan_timun'] = [
        //         'menu_id' => $paketMenu->id,
        //         'name' => $paketMenu->name,
        //         'price' => $paketMenu->price,
        //         'has_sambal_options' => $paketMenu->has_sambal_options,
        //         'has_lalapan_options' => $paketMenu->has_lalapan_options,
        //         'quantity' => 2,
        //         'sambal_type' => 'pisah',
        //         'lalapan_type' => 'kol_dan_timun',
        //     ];

        //     $this->cart[$paketMenu->id . '-campur-kol_saja'] = [
        //         'menu_id' => $paketMenu->id,
        //         'name' => $paketMenu->name,
        //         'price' => $paketMenu->price,
        //         'has_sambal_options' => $paketMenu->has_sambal_options,
        //         'has_lalapan_options' => $paketMenu->has_lalapan_options,
        //         'quantity' => 1,
        //         'sambal_type' => 'campur',
        //         'lalapan_type' => 'kol_saja',
        //     ];
        // }

        // if ($regularMenu) {
        //     $this->cart[$regularMenu->id . '-none-none'] = [
        //         'menu_id' => $regularMenu->id,
        //         'name' => $regularMenu->name,
        //         'price' => $regularMenu->price,
        //         'has_sambal_options' => $regularMenu->has_sambal_options,
        //         'has_lalapan_options' => $regularMenu->has_lalapan_options,
        //         'quantity' => 1,
        //         'sambal_type' => null,
        //         'lalapan_type' => null,
        //     ];
        // }
    }

    public function openModal()
    {
        $this->showModal = true;
        if ($this->allMenus->isNotEmpty()) {
            $this->selectedMenuId = $this->allMenus->first()->id;
            $this->selectedSambalType = 'campur';
            $this->selectedLalapanType = 'kol_dan_timun';
        }
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function addToCartFromModal()
    {
        $menu = Menu::find($this->selectedMenuId);
        if (!$menu) return;

        $sambal = $menu->has_sambal_options ? $this->selectedSambalType : 'none';
        $lalapan = $menu->has_lalapan_options ? $this->selectedLalapanType : 'none';

        $cartKey = $menu->id . '-' . $sambal . '-' . $lalapan;

        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity']++;
        } else {
            $this->cart[$cartKey] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'has_sambal_options' => $menu->has_sambal_options,
                'has_lalapan_options' => $menu->has_lalapan_options,
                'quantity' => 1,
                'sambal_type' => $menu->has_sambal_options ? $this->selectedSambalType : null,
                'lalapan_type' => $menu->has_lalapan_options ? $this->selectedLalapanType : null,
            ];
        }

        $this->closeModal();
    }

    // --- FUNGSI EDIT ITEM ---
    public function openEditModal($cartKey)
    {
        if (!isset($this->cart[$cartKey])) return;

        $item = $this->cart[$cartKey];
        $this->editingCartKey = $cartKey;
        $this->editMenuId = $item['menu_id'];
        $this->editQuantity = $item['quantity'];
        $this->editSambalType = $item['sambal_type'] ?? 'campur';
        $this->editLalapanType = $item['lalapan_type'] ?? 'kol_dan_timun';

        $this->showEditModal = true;
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingCartKey = null;
    }

    public function updateCartItem()
    {
        if (!$this->editingCartKey || !isset($this->cart[$this->editingCartKey])) return;

        $menu = Menu::find($this->editMenuId);
        if (!$menu) return;

        // Hapus key lama dari cart
        unset($this->cart[$this->editingCartKey]);

        // Buat key baru berdasarkan variasi yang di-update
        $sambal = $menu->has_sambal_options ? $this->editSambalType : 'none';
        $lalapan = $menu->has_lalapan_options ? $this->editLalapanType : 'none';
        $newCartKey = $menu->id . '-' . $sambal . '-' . $lalapan;

        // Jika kombinasi baru sudah ada, gabungkan quantity-nya, jika belum buat baru
        if (isset($this->cart[$newCartKey])) {
            $this->cart[$newCartKey]['quantity'] += $this->editQuantity;
        } else {
            $this->cart[$newCartKey] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'has_sambal_options' => $menu->has_sambal_options,
                'has_lalapan_options' => $menu->has_lalapan_options,
                'quantity' => max(1, $this->editQuantity),
                'sambal_type' => $menu->has_sambal_options ? $this->editSambalType : null,
                'lalapan_type' => $menu->has_lalapan_options ? $this->editLalapanType : null,
            ];
        }

        $this->closeEditModal();
    }

    public function increment($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity']++;
        }
    }

    public function decrement($cartKey)
    {
        if (isset($this->cart[$cartKey])) {
            $this->cart[$cartKey]['quantity']--;
            if ($this->cart[$cartKey]['quantity'] <= 0) {
                unset($this->cart[$cartKey]);
            }
        }
    }

    public function getTotalProperty()
    {
        $total = 0;
        foreach ($this->cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        return $total;
    }

    public function checkout()
    {
        $this->validate([
            'customerName' => 'required|min:3',
        ]);

        if (empty($this->cart)) {
            session()->flash('error', 'Keranjang belanja masih kosong.');
            return;
        }

        $total = $this->getTotalProperty();

        $order = Order::create([
            'customer_name' => $this->customerName,
            'total_price' => $total,
            'status' => 'pending',
        ]);

        foreach ($this->cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'menu_id' => $item['menu_id'],
                'quantity' => $item['quantity'],
                'sambal_type' => $item['sambal_type'],
                'lalapan_type' => $item['lalapan_type'],
                'subtotal' => $item['price'] * $item['quantity'],
            ]);
        }

        $this->successMessage = 'Pesanan berhasil dibuat dengan ID #' . $order->id;
        $this->reset(['customerName', 'cart']);
    }

    public function render()
    {
        return view('livewire.order-form');
    }
}
