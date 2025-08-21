<?php

namespace App\Models;

use CodeIgniter\Model;

class CategoryModel extends Model
{
    protected $table      = 'categories';
    protected $primaryKey = 'id';
    protected $useTimestamps = true;
    protected $useSoftDeletes = true;

    protected $allowedFields = ['name', 'description'];

    protected $validationRules = [
        'name' => 'required|min_length[2]|is_unique[categories.name,id,{id}]',
    ];
}
