<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Model;

use MohamadAbduh\Belajar\PHP\MVC\App\Database;

class Supplier
{
    public static function all(): array
    {
        $statement = Database::getConnection()->query(
            "SELECT s.*, COUNT(p.id) AS jumlah_produk
             FROM supplier s
             LEFT JOIN produk p ON p.supplier_id = s.id
             GROUP BY s.id
             ORDER BY s.id DESC"
        );

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::getConnection()->prepare('SELECT * FROM supplier WHERE id = ?');
        $statement->execute([$id]);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public static function create(array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'INSERT INTO supplier (kode_supplier, nama_supplier, telepon, alamat) VALUES (?, ?, ?, ?)'
        );

        $statement->execute([
            trim($data['kode_supplier'] ?? ''),
            trim($data['nama_supplier'] ?? ''),
            trim($data['telepon'] ?? ''),
            trim($data['alamat'] ?? ''),
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE supplier SET kode_supplier = ?, nama_supplier = ?, telepon = ?, alamat = ? WHERE id = ?'
        );

        $statement->execute([
            trim($data['kode_supplier'] ?? ''),
            trim($data['nama_supplier'] ?? ''),
            trim($data['telepon'] ?? ''),
            trim($data['alamat'] ?? ''),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::getConnection()->prepare('DELETE FROM supplier WHERE id = ?');
        $statement->execute([$id]);
    }
}
