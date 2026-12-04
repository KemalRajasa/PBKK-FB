<?php

namespace App\Controllers;

use App\Models\ProductModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Pages extends BaseController
{
    public const CATEGORIES = [
        'coffee'     => 'Kopi',
        'non-coffee' => 'Non-Kopi',
        'pastry'     => 'Pastry',
    ];

    public function home(): string
    {
        $featured = (new ProductModel())->orderBy('price', 'DESC')->findAll(3);

        return view('pages/home', ['title' => 'Beranda', 'featured' => $featured]);
    }

    public function menu(string $slug): string
    {
        if (! isset(self::CATEGORIES[$slug])) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('pages/menu', [
            'title'    => self::CATEGORIES[$slug],
            'products' => (new ProductModel())->where('category', $slug)->findAll(),
        ]);
    }

    public function about(): string
    {
        return view('pages/about', ['title' => 'Tentang Kami']);
    }

    public function cart(): string
    {
        return view('pages/cart', ['title' => 'Keranjang']);
    }

    public function contact(): string
    {
        return view('pages/contact', ['title' => 'Kontak']);
    }
}
