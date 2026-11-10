<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Menu;
use App\Models\OrderItem;

class MenuManager extends Component
{
    public $menus;

    // State untuk Modal Create
    public $showCreateModal = false;
    public $name = '';
    public $price = '';
    public $has_sambal_options = false;
    public $has_lalapan_options = false;

    // State untuk Modal Edit
    public $showEditModal = false;
    public $editingMenuId = null;
    public $editName = '';
    public $editPrice = '';
    public $editHasSambalOptions = false;
    public $editHasLalapanOptions = false;

    public $successMessage = '';
    public $errorMessage = '';

    public function mount()
    {
        $this->loadMenus();
    }

    public function loadMenus()
    {
        $this->menus = Menu::all();
    }

    // --- PROPERTI COMPUTED UNTUK MENGHITUNG MENU HABIS ---
    public function getOutCountProperty()
    {
        return Menu::where('is_active', false)->count();
    }

    public function openCreateModal()
    {
        $this->reset(['name', 'price', 'has_sambal_options', 'has_lalapan_options', 'errorMessage']);
        $this->showCreateModal = true;
    }

    public function closeCreateModal()
    {
        $this->showCreateModal = false;
    }

    public function saveMenu()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'has_sambal_options' => 'boolean',
            'has_lalapan_options' => 'boolean',
        ]);

        Menu::create([
            'name' => $this->name,
            'price' => $this->price,
            'has_sambal_options' => $this->has_sambal_options,
            'has_lalapan_options' => $this->has_lalapan_options,
            'is_active' => true, // Default aktif saat dibuat
        ]);

        $this->successMessage = 'Menu baru berhasil ditambahkan!';
        $this->errorMessage = '';
        $this->closeCreateModal();
        $this->loadMenus();
    }

    public function openEditMenuModal($menuId)
    {
        $menu = Menu::find($menuId);
        if (!$menu) return;

        $this->editingMenuId = $menu->id;
        $this->editName = $menu->name;
        $this->editPrice = $menu->price;
        $this->editHasSambalOptions = (bool) $menu->has_sambal_options;
        $this->editHasLalapanOptions = (bool) $menu->has_lalapan_options;
        $this->errorMessage = '';

        $this->showEditModal = true;
    }

    public function closeEditMenuModal()
    {
        $this->showEditModal = false;
        $this->editingMenuId = null;
    }

    public function updateMenu()
    {
        $this->validate([
            'editName' => 'required|string|max:255',
            'editPrice' => 'required|numeric|min:0',
            'editHasSambalOptions' => 'boolean',
            'editHasLalapanOptions' => 'boolean',
        ]);

        $menu = Menu::find($this->editingMenuId);
        if ($menu) {
            $menu->update([
                'name' => $this->editName,
                'price' => $this->editPrice,
                'has_sambal_options' => $this->editHasSambalOptions,
                'has_lalapan_options' => $this->editHasLalapanOptions,
            ]);

            $this->successMessage = 'Menu berhasil diperbarui!';
            $this->errorMessage = '';
            $this->closeEditMenuModal();
            $this->loadMenus();
        }
    }

    public function deleteMenu($menuId)
    {
        $this->successMessage = '';
        $this->errorMessage = '';

        $isOrdered = OrderItem::where('menu_id', $menuId)->exists();

        if ($isOrdered) {
            $this->errorMessage = 'Menu ini tidak dapat dihapus karena sudah memiliki riwayat transaksi/pesanan. Anda bisa melakukan Edit untuk mengubah nama atau harganya.';
            return;
        }

        $menu = Menu::find($menuId);
        if ($menu) {
            try {
                $menu->delete();
                $this->successMessage = 'Menu berhasil dihapus.';
                $this->loadMenus();
            } catch (\Exception $e) {
                $this->errorMessage = 'Terjadi kesalahan saat menghapus menu: ' . $e->getMessage();
            }
        }
    }

    public function render()
    {
        return view('livewire.menu-manager');
    }
}
