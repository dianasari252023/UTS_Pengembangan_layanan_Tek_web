<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Controller;

use Exception;
use MohamadAbduh\Belajar\PHP\MVC\App\View;
use MohamadAbduh\Belajar\PHP\MVC\Model\Kategori;
use MohamadAbduh\Belajar\PHP\MVC\Model\Produk;
use MohamadAbduh\Belajar\PHP\MVC\Model\Supplier;

class ProdukController
{
    public function index(): void
    {
        View::render('Produk/index', [
            'title' => 'Data Produk',
            'heading' => 'Data Produk',
            'items' => Produk::all(),
        ]);
    }

    public function create(): void
    {
        View::render('Produk/create', [
            'title' => 'Tambah Produk',
            'heading' => 'Tambah Produk',
            'kategori' => Kategori::all(),
            'supplier' => Supplier::all(),
        ]);
    }

    public function store(): void
    {
        try {
            Produk::create($_POST);
            $_SESSION['flash_success'] = 'Produk berhasil ditambahkan.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Produk gagal ditambahkan: ' . $exception->getMessage();
        }

        header('Location: /produk');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $item = Produk::find($id);

        if (!$item) {
            $_SESSION['flash_error'] = 'Produk tidak ditemukan.';
            header('Location: /produk');
            exit;
        }

        View::render('Produk/edit', [
            'title' => 'Edit Produk',
            'heading' => 'Edit Produk',
            'item' => $item,
            'kategori' => Kategori::all(),
            'supplier' => Supplier::all(),
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Produk::update($id, $_POST);
            $_SESSION['flash_success'] = 'Produk berhasil diperbarui.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Produk gagal diperbarui: ' . $exception->getMessage();
        }

        header('Location: /produk');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Produk::delete($id);
            $_SESSION['flash_success'] = 'Produk berhasil dihapus.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Produk tidak bisa dihapus karena masih dipakai oleh transaksi.';
        }

        header('Location: /produk');
        exit;
    }
}
