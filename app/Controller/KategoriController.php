<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Controller;

use Exception;
use MohamadAbduh\Belajar\PHP\MVC\App\View;
use MohamadAbduh\Belajar\PHP\MVC\Model\Kategori;

class KategoriController
{
    public function index(): void
    {
        View::render('Kategori/index', [
            'title' => 'Data Kategori',
            'heading' => 'Data Kategori',
            'items' => Kategori::all(),
        ]);
    }

    public function create(): void
    {
        View::render('Kategori/create', [
            'title' => 'Tambah Kategori',
            'heading' => 'Tambah Kategori',
        ]);
    }

    public function store(): void
    {
        try {
            Kategori::create($_POST);
            $_SESSION['flash_success'] = 'Kategori berhasil ditambahkan.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Kategori gagal ditambahkan: ' . $exception->getMessage();
        }

        header('Location: /kategori');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $item = Kategori::find($id);

        if (!$item) {
            $_SESSION['flash_error'] = 'Kategori tidak ditemukan.';
            header('Location: /kategori');
            exit;
        }

        View::render('Kategori/edit', [
            'title' => 'Edit Kategori',
            'heading' => 'Edit Kategori',
            'item' => $item,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Kategori::update($id, $_POST);
            $_SESSION['flash_success'] = 'Kategori berhasil diperbarui.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Kategori gagal diperbarui: ' . $exception->getMessage();
        }

        header('Location: /kategori');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Kategori::delete($id);
            $_SESSION['flash_success'] = 'Kategori berhasil dihapus.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Kategori tidak bisa dihapus karena masih dipakai oleh produk.';
        }

        header('Location: /kategori');
        exit;
    }
}
