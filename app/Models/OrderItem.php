<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['order_id', 'menu_id', 'quantity', 'sambal_type', 'lalapan_type', 'subtotal'];

    public function menu()
    {
        return $this->belongsTo(Menu::class);
    }
}
