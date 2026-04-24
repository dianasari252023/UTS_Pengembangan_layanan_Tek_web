<?php

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use MohamadAbduh\Belajar\PHP\MVC\App\Router;
use MohamadAbduh\Belajar\PHP\MVC\Controller\HomeController;
use MohamadAbduh\Belajar\PHP\MVC\Controller\KategoriController;
use MohamadAbduh\Belajar\PHP\MVC\Controller\ProdukController;
use MohamadAbduh\Belajar\PHP\MVC\Controller\SupplierController;
use MohamadAbduh\Belajar\PHP\MVC\Controller\TransaksiController;

Router::add('GET', '/', HomeController::class, 'index');
Router::add('GET', '/hello', HomeController::class, 'hello');
Router::add('GET', '/world', HomeController::class, 'world');

Router::add('GET', '/kategori', KategoriController::class, 'index');
Router::add('GET', '/kategori/tambah', KategoriController::class, 'create');
Router::add('POST', '/kategori/tambah', KategoriController::class, 'store');
Router::add('GET', '/kategori/edit', KategoriController::class, 'edit');
Router::add('POST', '/kategori/edit', KategoriController::class, 'update');
Router::add('POST', '/kategori/hapus', KategoriController::class, 'delete');

Router::add('GET', '/supplier', SupplierController::class, 'index');
Router::add('GET', '/supplier/tambah', SupplierController::class, 'create');
Router::add('POST', '/supplier/tambah', SupplierController::class, 'store');
Router::add('GET', '/supplier/edit', SupplierController::class, 'edit');
Router::add('POST', '/supplier/edit', SupplierController::class, 'update');
Router::add('POST', '/supplier/hapus', SupplierController::class, 'delete');

Router::add('GET', '/produk', ProdukController::class, 'index');
Router::add('GET', '/produk/tambah', ProdukController::class, 'create');
Router::add('POST', '/produk/tambah', ProdukController::class, 'store');
Router::add('GET', '/produk/edit', ProdukController::class, 'edit');
Router::add('POST', '/produk/edit', ProdukController::class, 'update');
Router::add('POST', '/produk/hapus', ProdukController::class, 'delete');
Router::add('GET', '/products', ProdukController::class, 'index');

Router::add('GET', '/transaksi', TransaksiController::class, 'index');
Router::add('GET', '/transaksi/tambah', TransaksiController::class, 'create');
Router::add('POST', '/transaksi/tambah', TransaksiController::class, 'store');
Router::add('GET', '/transaksi/edit', TransaksiController::class, 'edit');
Router::add('POST', '/transaksi/edit', TransaksiController::class, 'update');
Router::add('POST', '/transaksi/hapus', TransaksiController::class, 'delete');

Router::run();
