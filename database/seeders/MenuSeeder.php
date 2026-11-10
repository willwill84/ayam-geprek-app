<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Menu;

class MenuSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Menu::create([
            'name' => 'Paket Ayam Geprek',
            'price' => 25000,
            'has_sambal_options' => true,
            'has_lalapan_options' => true,
            'is_active' => true,
        ]);

        Menu::create([
            'name' => 'Ayam Geprek (Ala Carte)',
            'price' => 23000,
            'has_sambal_options' => false,
            'has_lalapan_options' => false,
            'is_active' => true,
        ]);
    }
}
