<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\StockMovementModel;

class StockMovements extends BaseController
{

    public function index()
    {
        $db = \Config\Database::connect();
        $builder = $db->table('stock_movements')
            ->select('stock_movements.*, products.name as product_name')
            ->join('products', 'products.id = stock_movements.product_id')
            ->orderBy('stock_movements.created_at', 'DESC');

        $data['movements'] = $builder->get()->getResultArray();

        return view('movements/index', $data);
    }


    public function create()
    {
        $productModel = new ProductModel();
        return view('movements/create', [
            'products' => $productModel->orderBy('name')->findAll()
        ]);
    }

    public function store()
    {
        $movementModel = new StockMovementModel();
        $productModel  = new ProductModel();

        $data = $this->request->getPost();

        if (!$movementModel->validate($data)) {
            return redirect()->back()->withInput()->with('errors', $movementModel->errors());
        }

        $db = \Config\Database::connect();
        $db->transStart();

        // Save movement
        $movementModel->insert([
            'product_id' => $data['product_id'],
            'type'       => $data['type'],
            'quantity'   => (int)$data['quantity'],
            'reference'  => $data['reference'] ?? null,
            'notes'      => $data['notes'] ?? null,
        ]);



        // Update product quantity with row lock
        $product = $db->table('products')
            ->where('id', $data['product_id'])
            ->get()
            ->getRowArray();

        if (!$product) {
            $db->transRollback();
            return redirect()->back()->with('errors', ['Product not found']);
        }

        $qty = (int)$product['quantity'];
        $delta = (int)$data['quantity'];

        switch ($data['type']) {
            case 'IN':
                $qty += $delta;
                break;
            case 'OUT':
                $qty -= $delta;
                if ($qty < 0) $qty = 0;
                break;
            case 'ADJUST':
                $qty = $delta;
                break;
        }

        $db->table('products')
            ->where('id', $product['id'])
            ->update(['quantity' => $qty]);

        $productModel->update($product['id'], ['quantity' => $qty]);

        $db->transComplete();

        if ($db->transStatus() === false) {
            return redirect()->back()->with('errors', ['Failed to save movement']);
        }

        return redirect()->to('/products')->with('message', 'Stock updated');
    }

    public function filter($type)
    {
        $movementModel = new \App\Models\StockMovementModel();
        $productModel  = new \App\Models\ProductModel();

        $movements = $movementModel->where('type', strtoupper($type))
            ->orderBy('created_at', 'DESC')
            ->findAll();

        return view('movements/index', [
            'movements' => $movements,
            'products'  => $productModel->findAll(),
            'filterType' => strtoupper($type)
        ]);
    }
}
