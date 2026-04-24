<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Form</span>
        <h1><?= e($model['heading']) ?></h1>
        <p class="muted">Produk harus memilih kategori dan supplier karena keduanya adalah foreign key.</p>

        <form method="POST" action="/produk/tambah">
            <div class="form-row">
                <div class="form-group">
                    <label for="kode_produk">Kode Produk</label>
                    <input type="text" id="kode_produk" name="kode_produk" placeholder="Contoh: PRD-004" required>
                </div>
                <div class="form-group">
                    <label for="nama_produk">Nama Produk</label>
                    <input type="text" id="nama_produk" name="nama_produk" placeholder="Contoh: Mouse Wireless" required>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="kategori_id">Kategori</label>
                    <select id="kategori_id" name="kategori_id" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php foreach ($model['kategori'] as $kategori): ?>
                            <option value="<?= e($kategori['id']) ?>"><?= e($kategori['nama_kategori']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="supplier_id">Supplier</label>
                    <select id="supplier_id" name="supplier_id" required>
                        <option value="">-- Pilih Supplier --</option>
                        <?php foreach ($model['supplier'] as $supplier): ?>
                            <option value="<?= e($supplier['id']) ?>"><?= e($supplier['nama_supplier']) ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label for="harga">Harga</label>
                    <input type="number" id="harga" name="harga" min="0" placeholder="Contoh: 85000" required>
                </div>
                <div class="form-group">
                    <label for="stok">Stok</label>
                    <input type="number" id="stok" name="stok" min="0" placeholder="Contoh: 15" required>
                </div>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="/produk">Kembali</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
