<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Cola 500ml', 'sku' => 'COLA-500', 'category_id' => 1, 'cost_price' => 18.50, 'sell_price' => 25.00, 'quantity' => 100],
            ['name' => 'Potato Chips 100g', 'sku' => 'CHIP-100', 'category_id' => 2, 'cost_price' => 20.00, 'sell_price' => 30.00, 'quantity' => 50],
            ['name' => 'A4 Notebook', 'sku' => 'NOTE-A4', 'category_id' => 3, 'cost_price' => 30.00, 'sell_price' => 45.00, 'quantity' => 75],
        ];
        $this->db->table('products')->insertBatch($data);
    }
}
