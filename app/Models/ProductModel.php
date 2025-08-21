<?php

namespace App\Models;

use CodeIgniter\Model;

class ProductModel extends Model
{
    protected $table      = 'products';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    protected $allowedFields = [
        'name','sku','category_id','cost_price','sell_price','quantity'
    ];

    protected $validationRules = [
        'name'        => 'required|min_length[2]',
        'sku'         => 'required|min_length[2]|is_unique[products.sku,id,{id}]',
        'category_id' => 'required|integer',
        'cost_price'  => 'permit_empty|decimal',
        'sell_price'  => 'permit_empty|decimal',
        'quantity'    => 'permit_empty|integer',
    ];

    public function withCategory()
    {
        return $this->select('products.*, categories.name as category_name')
                    ->join('categories','categories.id = products.category_id','left');
    }
}
