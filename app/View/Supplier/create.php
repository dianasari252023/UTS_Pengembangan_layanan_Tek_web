<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Form</span>
        <h1><?= e($model['heading']) ?></h1>
        <p class="muted">Data akan disimpan ke tabel <b>supplier</b>.</p>

        <form method="POST" action="/supplier/tambah">
            <div class="form-row">
                <div class="form-group">
                    <label for="kode_supplier">Kode Supplier</label>
                    <input type="text" id="kode_supplier" name="kode_supplier" placeholder="Contoh: SUP-004" required>
                </div>
                <div class="form-group">
                    <label for="nama_supplier">Nama Supplier</label>
                    <input type="text" id="nama_supplier" name="nama_supplier" placeholder="Contoh: PT Maju Bersama" required>
                </div>
            </div>
            <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" id="telepon" name="telepon" placeholder="Contoh: 081234567890">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat" placeholder="Masukkan alamat supplier"></textarea>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="/supplier">Kembali</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
