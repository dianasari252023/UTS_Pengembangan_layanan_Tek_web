<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Controller;

use Exception;
use MohamadAbduh\Belajar\PHP\MVC\App\View;
use MohamadAbduh\Belajar\PHP\MVC\Model\Produk;
use MohamadAbduh\Belajar\PHP\MVC\Model\Transaksi;

class TransaksiController
{
    public function index(): void
    {
        View::render('Transaksi/index', [
            'title' => 'Data Transaksi',
            'heading' => 'Data Transaksi',
            'items' => Transaksi::all(),
        ]);
    }

    public function create(): void
    {
        View::render('Transaksi/create', [
            'title' => 'Tambah Transaksi',
            'heading' => 'Tambah Transaksi',
            'produk' => Produk::all(),
        ]);
    }

    public function store(): void
    {
        try {
            Transaksi::create($_POST);
            $_SESSION['flash_success'] = 'Transaksi berhasil ditambahkan.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Transaksi gagal ditambahkan: ' . $exception->getMessage();
        }

        header('Location: /transaksi');
        exit;
    }

    public function edit(): void
    {
        $id = (int) ($_GET['id'] ?? 0);
        $item = Transaksi::find($id);

        if (!$item) {
            $_SESSION['flash_error'] = 'Transaksi tidak ditemukan.';
            header('Location: /transaksi');
            exit;
        }

        View::render('Transaksi/edit', [
            'title' => 'Edit Transaksi',
            'heading' => 'Edit Transaksi',
            'item' => $item,
            'produk' => Produk::all(),
        ]);
    }

    public function update(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Transaksi::update($id, $_POST);
            $_SESSION['flash_success'] = 'Transaksi berhasil diperbarui.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Transaksi gagal diperbarui: ' . $exception->getMessage();
        }

        header('Location: /transaksi');
        exit;
    }

    public function delete(): void
    {
        $id = (int) ($_GET['id'] ?? 0);

        try {
            Transaksi::delete($id);
            $_SESSION['flash_success'] = 'Transaksi berhasil dihapus.';
        } catch (Exception $exception) {
            $_SESSION['flash_error'] = 'Transaksi gagal dihapus: ' . $exception->getMessage();
        }

        header('Location: /transaksi');
        exit;
    }
}
