<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Model;

use MohamadAbduh\Belajar\PHP\MVC\App\Database;
use PDO;
use RuntimeException;

class Transaksi
{
    public static function all(): array
    {
        $statement = Database::getConnection()->query(
            "SELECT t.*, p.kode_produk, p.nama_produk, k.nama_kategori, s.nama_supplier
             FROM transaksi t
             INNER JOIN produk p ON p.id = t.produk_id
             INNER JOIN kategori k ON k.id = p.kategori_id
             INNER JOIN supplier s ON s.id = p.supplier_id
             ORDER BY t.id DESC"
        );

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::getConnection()->prepare(
            "SELECT t.*, p.kode_produk, p.nama_produk
             FROM transaksi t
             INNER JOIN produk p ON p.id = t.produk_id
             WHERE t.id = ?"
        );
        $statement->execute([$id]);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public static function create(array $data): void
    {
        $pdo = Database::getConnection();
        $produk = self::findProduk((int) ($data['produk_id'] ?? 0));
        $jumlah = (int) ($data['jumlah'] ?? 0);
        $hargaSatuan = (float) $produk['harga'];
        $totalHarga = $jumlah * $hargaSatuan;

        $statement = $pdo->prepare(
            'INSERT INTO transaksi (kode_transaksi, tanggal, produk_id, jumlah, harga_satuan, total_harga) VALUES (?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            trim($data['kode_transaksi'] ?? ''),
            trim($data['tanggal'] ?? ''),
            (int) $produk['id'],
            $jumlah,
            $hargaSatuan,
            $totalHarga,
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $produk = self::findProduk((int) ($data['produk_id'] ?? 0));
        $jumlah = (int) ($data['jumlah'] ?? 0);
        $hargaSatuan = (float) $produk['harga'];
        $totalHarga = $jumlah * $hargaSatuan;

        $statement = Database::getConnection()->prepare(
            'UPDATE transaksi SET kode_transaksi = ?, tanggal = ?, produk_id = ?, jumlah = ?, harga_satuan = ?, total_harga = ? WHERE id = ?'
        );

        $statement->execute([
            trim($data['kode_transaksi'] ?? ''),
            trim($data['tanggal'] ?? ''),
            (int) $produk['id'],
            $jumlah,
            $hargaSatuan,
            $totalHarga,
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::getConnection()->prepare('DELETE FROM transaksi WHERE id = ?');
        $statement->execute([$id]);
    }

    private static function findProduk(int $produkId): array
    {
        $statement = Database::getConnection()->prepare('SELECT id, harga FROM produk WHERE id = ?');
        $statement->execute([$produkId]);
        $produk = $statement->fetch(PDO::FETCH_ASSOC);

        if (!$produk) {
            throw new RuntimeException('Produk tidak ditemukan.');
        }

        return $produk;
    }
}
