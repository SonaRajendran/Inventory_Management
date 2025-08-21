<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $data = [
            ['name' => 'Beverages', 'description' => 'Drinks & juices'],
            ['name' => 'Snacks', 'description' => 'Packaged snacks'],
            ['name' => 'Stationery', 'description' => 'Office items'],
        ];
        $this->db->table('categories')->insertBatch($data);
    }
}
