<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Form</span>
        <h1><?= e($model['heading']) ?></h1>

        <form method="POST" action="/kategori/edit?id=<?= e($model['item']['id']) ?>">
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" value="<?= e($model['item']['nama_kategori']) ?>" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi"><?= e($model['item']['deskripsi']) ?></textarea>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Update</button>
                <a class="btn btn-secondary" href="/kategori">Kembali</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
