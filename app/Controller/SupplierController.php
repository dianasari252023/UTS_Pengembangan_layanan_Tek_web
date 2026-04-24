<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Controller;

use Exception;
use MohamadAbduh\Belajar\PHP\MVC\App\View;
use MohamadAbduh\Belajar\PHP\MVC\Model\Supplier;

class SupplierController
{
    public function index(): void
    {
        View::render('Supplier/index', [
            'title' => 'Data Supplier',
            'heading' => 'Data Supplier',
            'items' => Supplier::all(),
        ]);
    }

    public function create(): void
    {
        View::render('Supplier/create', [
            'title' => 'Tambah Supplier',
            'heading' => 'Tambah Supplier',
        ]);
    }

    public function store(): void
    {
        try {
            Supplier::create($_POST);
            $_SESSION['flash_success'] = 'Supplier berhasil ditambahkan.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Supplier gagal ditambahkan: ' . $exception->getMessage();
        }

        header('Location: /supplier');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $item = Supplier::find($id);

        if (!$item) {
            $_SESSION['flash_error'] = 'Supplier tidak ditemukan.';
            header('Location: /supplier');
            exit;
        }

        View::render('Supplier/edit', [
            'title' => 'Edit Supplier',
            'heading' => 'Edit Supplier',
            'item' => $item,
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Supplier::update($id, $_POST);
            $_SESSION['flash_success'] = 'Supplier berhasil diperbarui.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Supplier gagal diperbarui: ' . $exception->getMessage();
        }

        header('Location: /supplier');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Supplier::delete($id);
            $_SESSION['flash_success'] = 'Supplier berhasil dihapus.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Supplier tidak bisa dihapus karena masih dipakai oleh produk.';
        }

        header('Location: /supplier');
        exit;
    }
}
