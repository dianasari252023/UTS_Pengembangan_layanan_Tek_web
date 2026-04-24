<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Master Data</span>
        <h1><?= e($model['heading']) ?></h1>
        <div class="toolbar">
            <p class="muted">Data kategori tersimpan di tabel <b>kategori</b> dan berelasi dengan tabel <b>produk</b>.</p>
            <a class="btn" href="/kategori/tambah">+ Tambah Kategori</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th class="text-right">Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="5" class="muted">Belum ada data kategori.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($item['nama_kategori']) ?></td>
                            <td><?= e($item['deskripsi']) ?></td>
                            <td class="text-right"><?= e($item['jumlah_produk'] ?? 0) ?></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/kategori/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/kategori/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus kategori ini?')">
                                    <button class="btn btn-danger btn-small" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
