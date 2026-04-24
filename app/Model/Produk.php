<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Model;

use MohamadAbduh\Belajar\PHP\MVC\App\Database;

class Produk
{
    public static function all(): array
    {
        $statement = Database::getConnection()->query(
            "SELECT p.*, k.nama_kategori, s.nama_supplier
             FROM produk p
             INNER JOIN kategori k ON k.id = p.kategori_id
             INNER JOIN supplier s ON s.id = p.supplier_id
             ORDER BY p.id DESC"
        );

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::getConnection()->prepare(
            "SELECT p.*, k.nama_kategori, s.nama_supplier
             FROM produk p
             INNER JOIN kategori k ON k.id = p.kategori_id
             INNER JOIN supplier s ON s.id = p.supplier_id
             WHERE p.id = ?"
        );
        $statement->execute([$id]);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public static function create(array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'INSERT INTO produk (kode_produk, nama_produk, kategori_id, supplier_id, harga, stok) VALUES (?, ?, ?, ?, ?, ?)'
        );

        $statement->execute([
            trim($data['kode_produk'] ?? ''),
            trim($data['nama_produk'] ?? ''),
            (int) ($data['kategori_id'] ?? 0),
            (int) ($data['supplier_id'] ?? 0),
            (float) ($data['harga'] ?? 0),
            (int) ($data['stok'] ?? 0),
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE produk SET kode_produk = ?, nama_produk = ?, kategori_id = ?, supplier_id = ?, harga = ?, stok = ? WHERE id = ?'
        );

        $statement->execute([
            trim($data['kode_produk'] ?? ''),
            trim($data['nama_produk'] ?? ''),
            (int) ($data['kategori_id'] ?? 0),
            (int) ($data['supplier_id'] ?? 0),
            (float) ($data['harga'] ?? 0),
            (int) ($data['stok'] ?? 0),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::getConnection()->prepare('DELETE FROM produk WHERE id = ?');
        $statement->execute([$id]);
    }
}
