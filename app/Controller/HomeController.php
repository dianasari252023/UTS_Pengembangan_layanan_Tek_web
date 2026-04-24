<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Controller;

use MohamadAbduh\Belajar\PHP\MVC\App\View;

class HomeController
{
    public function index(): void
    {
        $model = [
            'title' => 'Dashboard PHP MVC Database',
            'content' => 'Selamat Datang di Aplikasi PHP MVC Database',
            'description' => 'Aplikasi ini berisi fitur kategori, produk, supplier, dan transaksi dengan pola Model-View-Controller serta database MySQL yang saling berelasi.',
            'menus' => [
                ['title' => 'Kategori', 'url' => '/kategori', 'description' => 'Kelola data kategori produk. Relasi: kategori memiliki banyak produk.'],
                ['title' => 'Produk', 'url' => '/produk', 'description' => 'Kelola data produk. Relasi: produk memiliki kategori dan supplier.'],
                ['title' => 'Supplier', 'url' => '/supplier', 'description' => 'Kelola data pemasok barang. Relasi: supplier memiliki banyak produk.'],
                ['title' => 'Transaksi', 'url' => '/transaksi', 'description' => 'Kelola transaksi produk. Relasi: transaksi memilih produk dan menghitung total otomatis.'],
            ],
        ];

        View::render('Home/index', $model);
    }

    public function hello(): void
    {
        echo 'HomeController.hello()';
    }

    public function world(): void
    {
        echo 'HomeController.world()';
    }
}
