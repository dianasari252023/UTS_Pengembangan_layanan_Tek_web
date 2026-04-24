<?php require __DIR__ . '/../partials/header.php'; ?>

<style>
body {
  background: #f1f4f9;
  font-family: 'Segoe UI', sans-serif;
}

/* CONTAINER */
.container {
  max-width: 1100px;
  margin: auto;
  padding: 20px;
}

/* HEADER CARD */
.card {
  padding: 30px;
  border-radius: 15px;
  margin-bottom: 25px;
  text-align: center;
  background: linear-gradient(135deg,#6c5ce7,#00cec9);
  color: white;
  box-shadow: 0 5px 15px rgba(0,0,0,0.1);
}

.card h1 {
  font-size: 28px;
  font-weight: bold;
}

.card p {
  opacity: 0.9;
}

/* GRID */
.grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(230px, 1fr));
  gap: 20px;
  margin-bottom: 30px;
}

/* MENU CARD */
.menu-card {
  padding: 20px;
  border-radius: 12px;
  text-decoration: none;
  color: #333;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
  transition: 0.3s;
  position: relative;
  overflow: hidden;
}

/* ANIMASI */
.menu-card::before {
  content: "";
  position: absolute;
  width: 100%;
  height: 100%;
  background: rgba(255,255,255,0.1);
  top: -100%;
  left: 0;
  transition: 0.4s;
}

.menu-card:hover::before {
  top: 0;
}

.menu-card:hover {
  transform: translateY(-6px);
  box-shadow: 0 10px 25px rgba(0,0,0,0.2);
}

.menu-card:active {
  transform: scale(0.96);
}

/* TEXT */
.title {
  font-size: 18px;
  font-weight: 600;
  margin-bottom: 8px;
}

.desc {
  font-size: 14px;
  opacity: 0.9;
}

/* WARNA MENU */
.menu-card:nth-child(1) {
  background: linear-gradient(135deg, #667eea, #764ba2);
  color: white;
}

.menu-card:nth-child(2) {
  background: linear-gradient(135deg, #43cea2, #185a9d);
  color: white;
}

.menu-card:nth-child(3) {
  background: linear-gradient(135deg, #f7971e, #ffd200);
  color: black;
}

.menu-card:nth-child(4) {
  background: linear-gradient(135deg, #ff6a00, #ee0979);
  color: white;
}

/* STAT CARD */
.stat-card {
  padding: 20px;
  border-radius: 12px;
  color: white;
  text-align: center;
  font-weight: bold;
}

.stat-card h3 {
  font-size: 16px;
}

.stat-card p {
  font-size: 24px;
  margin-top: 5px;
}

/* AKTIVITAS & AKSI */
.box {
  background: white;
  padding: 20px;
  border-radius: 12px;
  margin-bottom: 20px;
  box-shadow: 0 5px 15px rgba(0,0,0,0.08);
}

.box h3 {
  margin-bottom: 10px;
}

.btn {
  display: inline-block;
  margin-top: 10px;
  padding: 8px 12px;
  border-radius: 6px;
  background: linear-gradient(135deg,#6c5ce7,#00cec9);
  color: white;
  text-decoration: none;
}
</style>

<main class="container">

<!-- HEADER -->
<div class="card">
    <h1><?= e($model['content']) ?></h1>
    <p><?= e($model['description']) ?></p>
</div>

<!-- STATISTIK -->
<div class="grid">
    <div class="stat-card" style="background:#6c5ce7;">
        <h3>📂 Total Kategori</h3>
        <p>3</p>
    </div>
    <div class="stat-card" style="background:#00b894;">
        <h3>📦 Total Produk</h3>
        <p>10</p>
    </div>
    <div class="stat-card" style="background:#fdcb6e; color:black;">
        <h3>🚚 Total Supplier</h3>
        <p>5</p>
    </div>
    <div class="stat-card" style="background:#e17055;">
        <h3>💳 Total Transaksi</h3>
        <p>20</p>
    </div>
</div>

<!-- MENU -->
<div class="grid">
<?php
$icon = [
    'Kategori' => '🏷️',
    'Produk' => '📦',
    'Supplier' => '🚚',
    'Transaksi' => '💳'
];
?>
<?php foreach ($model['menus'] as $menu): ?>
    <a class="menu-card" href="<?= e($menu['url']) ?>">
        <h3 class="title"><?= $icon[$menu['title']] ?? '📁' ?> <?= e($menu['title']) ?></h3>
        <p class="desc"><?= e($menu['description']) ?></p>
    </a>
<?php endforeach; ?>
</div>

<!-- AKTIVITAS -->
<div class="box">
    <h3>🕒 Aktivitas Terbaru</h3>
    <ul>
        <li>Produk baru ditambahkan</li>
        <li>Transaksi berhasil diproses</li>
        <li>Supplier baru ditambahkan</li>
    </ul>
</div>

<!-- AKSI CEPAT -->
<div class="box">
    <h3>⚡ Aksi Cepat</h3>
    <a href="/produk/create" class="btn">+ Tambah Produk</a>
    <a href="/kategori/create" class="btn">+ Tambah Kategori</a>
</div>

</main>

<?php require __DIR__ . '/../partials/footer.php'; ?>