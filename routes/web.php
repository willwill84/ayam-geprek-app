<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\OrderForm;
use App\Livewire\MenuManager;
use App\Livewire\StockManager;
use App\Livewire\OrderList;
use App\Livewire\OrderDetail;


Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::get('/pesan-ayam-geprek', OrderForm::class);

    Route::get('/admin/menu', MenuManager::class);
    Route::get('/admin/stok', StockManager::class);
    Route::get('/admin/orders', OrderList::class)->name('order.list');
    Route::get('/admin/orders/{orderId}', OrderDetail::class)->name('order.detail');
    });


require __DIR__.'/settings.php';
