<?php

namespace MohamadAbduh\Belajar\PHP\MVC\Model;

use MohamadAbduh\Belajar\PHP\MVC\App\Database;

class Kategori
{
    public static function all(): array
    {
        $statement = Database::getConnection()->query(
            "SELECT k.*, COUNT(p.id) AS jumlah_produk
             FROM kategori k
             LEFT JOIN produk p ON p.kategori_id = k.id
             GROUP BY k.id
             ORDER BY k.id DESC"
        );

        return $statement->fetchAll();
    }

    public static function find(int $id): ?array
    {
        $statement = Database::getConnection()->prepare('SELECT * FROM kategori WHERE id = ?');
        $statement->execute([$id]);
        $result = $statement->fetch();

        return $result ?: null;
    }

    public static function create(array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)'
        );

        $statement->execute([
            trim($data['nama_kategori'] ?? ''),
            trim($data['deskripsi'] ?? ''),
        ]);
    }

    public static function update(int $id, array $data): void
    {
        $statement = Database::getConnection()->prepare(
            'UPDATE kategori SET nama_kategori = ?, deskripsi = ? WHERE id = ?'
        );

        $statement->execute([
            trim($data['nama_kategori'] ?? ''),
            trim($data['deskripsi'] ?? ''),
            $id,
        ]);
    }

    public static function delete(int $id): void
    {
        $statement = Database::getConnection()->prepare('DELETE FROM kategori WHERE id = ?');
        $statement->execute([$id]);
    }
}
