<?php

namespace App\Controllers;

use App\Models\CategoryModel;

class Categories extends BaseController
{
    public function index()
    {
        $model = new CategoryModel();
        $data['categories'] = $model->orderBy('name')->findAll();
        return view('categories/index', $data);
    }

    public function create()
    {
        return view('categories/create');
    }

    public function store()
    {
        $model = new CategoryModel();
        $data = $this->request->getPost();

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
        return redirect()->to('/categories')->with('message', 'Category created');
    }

    public function edit($id)
    {
        $model = new CategoryModel();
        $category = $model->find($id);
        if (!$category) return redirect()->to('/categories')->with('errors', ['Category not found']);
        return view('categories/edit', ['category' => $category]);
    }

    public function update($id)
    {
        $model = new CategoryModel();
        $data = $this->request->getPost();
        $data['id'] = $id;

        if (!$model->save($data)) {
            return redirect()->back()->withInput()->with('errors', $model->errors());
        }
        return redirect()->to('/categories')->with('message', 'Category updated');
    }

    public function delete($id)
    {
        $model = new CategoryModel();
        $model->delete($id);
        return redirect()->to('/categories')->with('message', 'Category deleted');
    }
}
