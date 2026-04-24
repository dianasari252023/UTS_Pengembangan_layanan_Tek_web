<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Master Data</span>
        <h1><?= e($model['heading']) ?></h1>
        <div class="toolbar">
            <p class="muted">Data supplier tersimpan di tabel <b>supplier</b> dan berelasi dengan tabel <b>produk</b>.</p>
            <a class="btn" href="/supplier/tambah">+ Tambah Supplier</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Nama Supplier</th>
                        <th>Telepon</th>
                        <th>Alamat</th>
                        <th class="text-right">Jumlah Produk</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="7" class="muted">Belum ada data supplier.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($item['kode_supplier']) ?></td>
                            <td><?= e($item['nama_supplier']) ?></td>
                            <td><?= e($item['telepon']) ?></td>
                            <td><?= e($item['alamat']) ?></td>
                            <td class="text-right"><?= e($item['jumlah_produk'] ?? 0) ?></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/supplier/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/supplier/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus supplier ini?')">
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
