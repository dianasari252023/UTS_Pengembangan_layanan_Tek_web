<?php require __DIR__ . '/../partials/header.php'; ?>

<main class="container">
    <section class="card">
        <span class="badge">Form</span>
        <h1><?= e($model['heading']) ?></h1>
        <p class="muted">Data akan disimpan ke tabel <b>kategori</b>.</p>

        <form method="POST" action="/kategori/tambah">
            <div class="form-group">
                <label for="nama_kategori">Nama Kategori</label>
                <input type="text" id="nama_kategori" name="nama_kategori" placeholder="Contoh: Elektronik" required>
            </div>
            <div class="form-group">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" placeholder="Masukkan deskripsi kategori"></textarea>
            </div>
            <div class="actions">
                <button class="btn" type="submit">Simpan</button>
                <a class="btn btn-secondary" href="/kategori">Kembali</a>
            </div>
        </form>
    </section>
</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>
