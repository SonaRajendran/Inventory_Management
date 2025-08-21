<?php

  namespace App\Models;

  use CodeIgniter\Model;

  class ItemModel extends Model
  {
      protected $table = 'items';
      protected $primaryKey = 'id';
      protected $allowedFields = ['name', 'quantity', 'price', 'description'];
      protected $useTimestamps = true;
      protected $createdField = 'created_at';
      protected $updatedField = 'updated_at';
  }