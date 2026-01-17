<?php

namespace Database\Seeders;

use App\Models\Resource;
use Illuminate\Database\Seeder;

class ResourceSeeder extends Seeder
{
    public function run(): void
    {
$items = [
    'Laptops', 
    'Arduino', 
    'Raspberry Pi', 
    '3D-printer', 
    'Study Rooms', 
    'Audio & Visual Equipment', 
    'Keyboard & Mouse', 
    'Soldering Station', 
    '(Any Cable)', 
    'Router', 
    'Flipper (Zero)', 
    'Smartboards', 
    'Servers', 
    'Switches (L2 & L3)'
];

        foreach ($items as $item) {
            Resource::create([
                'name' => $item,
                'is_available' => true,
                'status' => 'available'
            ]);
        }
    }
}