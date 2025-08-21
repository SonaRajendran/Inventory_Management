<?php

namespace App\Controllers;

use App\Models\ProductModel;

class Dashboard extends BaseController
{
  public function index()
{
    $productModel = new \App\Models\ProductModel();
    $movementModel = new \App\Models\StockMovementModel();

    $totalProducts = $productModel->countAllResults();
    $totalQty = $productModel->selectSum('quantity')->get()->getRow()->quantity;

    $in_count = $movementModel->where('type', 'IN')->countAllResults();
    $out_count = $movementModel->where('type', 'OUT')->countAllResults();
    $adjust_count = $movementModel->where('type', 'ADJUST')->countAllResults();

    return view('dashboard/index', [
        'totalProducts' => $totalProducts,
        'totalQty' => $totalQty,
        'in_count' => $in_count,
        'out_count' => $out_count,
        'adjust_count' => $adjust_count
    ]);
}

}
