<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Form</span>
        <h1><?= e($model['heading']) ?></h1>

        <form method="POST" action="/supplier/edit?id=<?= e($model['item']['id']) ?>">
            <div class="form-row">
                <div class="form-group">
                    <label for="kode_supplier">Kode Supplier</label>
                    <input type="text" id="kode_supplier" name="kode_supplier" value="<?= e($model['item']['kode_supplier']) ?>" required>
                </div>
                <div class="form-group">
                    <label for="nama_supplier">Nama Supplier</label>
                    <input type="text" id="nama_supplier" name="nama_supplier" value="<?= e($model['item']['nama_supplier']) ?>" required>
                </div>
            </div>
            <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" id="telepon" name="telepon" value="<?= e($model['item']['telepon']) ?>">
            </div>
            <div class="form-group">
                <label for="alamat">Alamat</label>
                <textarea id="alamat" name="alamat"><?= e($model['item']['alamat']) ?></textarea>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Update</button>
                <a class="btn btn-secondary" href="/supplier">Kembali</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
