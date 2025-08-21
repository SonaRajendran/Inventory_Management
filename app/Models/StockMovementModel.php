<?php

namespace App\Models;

use CodeIgniter\Model;

class StockMovementModel extends Model
{
    protected $table      = 'stock_movements';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;

    protected $allowedFields = ['product_id','type','quantity','reference','notes'];

    protected $validationRules = [
        'product_id' => 'required|integer',
        'type'       => 'required|in_list[IN,OUT,ADJUST]',
        'quantity'   => 'required|integer',
    ];
}
