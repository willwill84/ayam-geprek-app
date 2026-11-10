<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Menu;

class StockManager extends Component
{
    public $menus;
    public $successMessage = '';

    public function mount()
    {
        $this->loadMenus();
    }

    public function loadMenus()
    {
        $this->menus = Menu::all();
    }

    // Fungsi untuk toggle status stok secara langsung
    public function toggleStock($menuId)
    {
        $menu = Menu::find($menuId);
        if ($menu) {
            $menu->is_active = !$menu->is_active;
            $menu->save();

            $statusText = $menu->is_active ? 'Tersedia' : 'Habis / Nonaktif';
            $this->successMessage = "Status stok menu '{$menu->name}' berhasil diubah menjadi {$statusText}.";
            $this->loadMenus();
        }
    }

    public function render()
    {
        return view('livewire.stock-manager');
    }
}
