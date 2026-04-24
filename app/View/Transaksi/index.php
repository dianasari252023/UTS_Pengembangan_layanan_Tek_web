<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Transaksi</span>
        <h1><?= e($model['heading']) ?></h1>
        <div class="toolbar">
            <p class="muted">Transaksi mengambil data produk melalui relasi foreign key.</p>
            <a class="btn" href="/transaksi/tambah">+ Tambah Transaksi</a>
        </div>

        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Tanggal</th>
                        <th>Produk</th>
                        <th>Kategori</th>
                        <th>Supplier</th>
                        <th class="text-right">Jumlah</th>
                        <th class="text-right">Harga</th>
                        <th class="text-right">Total</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($model['items'])): ?>
                        <tr><td colspan="10" class="muted">Belum ada data transaksi.</td></tr>
                    <?php endif; ?>
                    <?php foreach ($model['items'] as $index => $item): ?>
                        <tr>
                            <td><?= $index + 1 ?></td>
                            <td><?= e($item['kode_transaksi']) ?></td>
                            <td><?= e($item['tanggal']) ?></td>
                            <td><?= e($item['nama_produk']) ?></td>
                            <td><?= e($item['nama_kategori']) ?></td>
                            <td><?= e($item['nama_supplier']) ?></td>
                            <td class="text-right"><?= e($item['jumlah']) ?></td>
                            <td class="text-right">Rp <?= number_format((float) $item['harga_satuan'], 0, ',', '.') ?></td>
                            <td class="text-right">Rp <?= number_format((float) $item['total_harga'], 0, ',', '.') ?></td>
                            <td>
                                <a class="btn btn-secondary btn-small" href="/transaksi/edit?id=<?= e($item['id']) ?>">Edit</a>
                                <form class="inline-form" method="POST" action="/transaksi/hapus?id=<?= e($item['id']) ?>" onsubmit="return confirm('Hapus transaksi ini?')">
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
