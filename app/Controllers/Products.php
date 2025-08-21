<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Products extends BaseController
{
    public function index()
    {
        $model = new ProductModel();
        $data['products'] = $model->withCategory()->orderBy('products.created_at','DESC')->findAll();
        return view('products/index', $data);
    }

    public function create()
    {
         helper('form'); // ✅ This loads set_select()
        $catModel = new CategoryModel();
        return view('products/create', ['categories' => $catModel->orderBy('name')->findAll()]);
    }

    public function store()
    {
        $model = new ProductModel();
        $data = $this->request->getPost();

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
        return redirect()->to('/products')->with('message', 'Product created');
    }

    public function edit($id)
    {
        $model = new ProductModel();
        $catModel = new CategoryModel();

        $product = $model->find($id);
        if (!$product) return redirect()->to('/products')->with('errors', ['Product not found']);

        return view('products/edit', [
            'product' => $product,
            'categories' => $catModel->orderBy('name')->findAll()
        ]);
    }

    public function update($id)
    {
        $model = new ProductModel();
        $data = $this->request->getPost();
        $data['id'] = $id;

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
        return redirect()->to('/products')->with('message', 'Product updated');
    }

    public function delete($id)
    {
        $model = new ProductModel();
        $model->delete($id);
        return redirect()->to('/products')->with('message', 'Product deleted');
    }
}
