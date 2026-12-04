<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Controllers\Pages;
use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Products extends BaseController
{
    public function index(): string
    {
        return view('admin/products/index', [
            'title'    => 'Kelola Produk',
            'products' => (new ProductModel())->orderBy('category')->orderBy('name')->findAll(),
        ]);
    }

    public function new(): string
    {
        return view('admin/products/form', ['title' => 'Tambah Produk']);
    }

    public function create()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();
        (new ProductModel())->insert($data);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $data['name'] . '" berhasil ditambahkan.');
    }

    public function edit(int $id): string
    {
        return view('admin/products/form', ['title' => 'Ubah Produk', 'product' => $this->findOr404($id)]);
    }

    public function update(int $id)
    {
        $this->findOr404($id);

        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();
        (new ProductModel())->update($id, $data);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $data['name'] . '" berhasil diubah.');
    }

    public function delete(int $id)
    {
        $product = $this->findOr404($id);
        (new ProductModel())->delete($id);

        return redirect()->to('/admin/products')->with('success', 'Produk "' . $product['name'] . '" berhasil dihapus.');
    }

    private function findOr404(int $id): array
    {
        return (new ProductModel())->find($id) ?? throw PageNotFoundException::forPageNotFound();
    }

    private function rules(): array
    {
        return [
            'category'    => 'required|in_list[' . implode(',', array_keys(Pages::CATEGORIES)) . ']',
            'name'        => 'required|max_length[100]',
            'description' => 'required|max_length[255]',
            'price'       => 'required|is_natural_no_zero|less_than_equal_to[10000000]',
            'icon'        => 'required|max_length[10]',
        ];
    }
}
