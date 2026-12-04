<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $this->db->table('products')->truncate();
        $this->db->table('products')->insertBatch([
            ['category' => 'coffee', 'name' => 'Kopi Tubruk', 'description' => 'Robusta Lampung, diseduh tradisional', 'price' => 12000, 'icon' => '☕'],
            ['category' => 'coffee', 'name' => 'Es Kopi Susu Aren', 'description' => 'Espresso, susu segar, gula aren', 'price' => 22000, 'icon' => '🥤'],
            ['category' => 'coffee', 'name' => 'V60 Gayo', 'description' => 'Manual brew arabika Aceh Gayo', 'price' => 28000, 'icon' => '🫖'],
            ['category' => 'coffee', 'name' => 'Cappuccino', 'description' => 'Espresso dengan foam susu tebal', 'price' => 25000, 'icon' => '☕'],
            ['category' => 'non-coffee', 'name' => 'Matcha Latte', 'description' => 'Matcha Jepang dan susu oat', 'price' => 26000, 'icon' => '🍵'],
            ['category' => 'non-coffee', 'name' => 'Cokelat Panas', 'description' => 'Dark chocolate 70% kakao', 'price' => 24000, 'icon' => '🍫'],
            ['category' => 'non-coffee', 'name' => 'Es Teh Leci', 'description' => 'Teh melati dengan buah leci', 'price' => 18000, 'icon' => '🧋'],
            ['category' => 'pastry', 'name' => 'Croissant Butter', 'description' => 'Croissant renyah, dipanggang tiap pagi', 'price' => 20000, 'icon' => '🥐'],
            ['category' => 'pastry', 'name' => 'Pisang Goreng Keju', 'description' => 'Pisang kepok, keju, susu kental manis', 'price' => 16000, 'icon' => '🍌'],
            ['category' => 'pastry', 'name' => 'Banana Bread', 'description' => 'Roti pisang dengan kenari', 'price' => 19000, 'icon' => '🍞'],
        ]);
    }
}
