<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    protected $fillable = ['name', 'price', 'has_sambal_options', 'has_lalapan_options', 'is_active'];
}
