<?php
if (!function_exists('e')) {
    function e($value): string {
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= e($model['title'] ?? 'E-Commerce MVC') ?></title>

<style>
* { box-sizing: border-box; margin:0; padding:0; }

body {
    font-family: Arial, sans-serif;
    background: #f5f7fa;
}

/* NAVBAR */
.navbar {
    background: linear-gradient(90deg, #6c5ce7, #00cec9);
    padding: 16px 24px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    color: white;
}

.navbar a {
    color: white;
    text-decoration: none;
    margin-left: 15px;
    position: relative;
}

.navbar a::after {
    content: '';
    height: 2px;
    width: 0%;
    background: white;
    position: absolute;
    left: 0;
    bottom: -4px;
    transition: 0.3s;
}

.navbar a:hover::after {
    width: 100%;
}

/* CONTAINER */
.container {
    width: 95%;
    max-width: 1200px;
    margin: 30px auto;
}

/* CARD */
.card {
    background: white;
    padding: 20px;
    border-radius: 15px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    margin-bottom: 20px;
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* GRID */
.grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px,1fr));
    gap: 20px;
}

/* MENU CARD */
.menu-card {
    padding: 20px;
    border-radius: 15px;
    text-decoration: none;
    color: black;
    background: white;
    box-shadow: 0 5px 15px rgba(0,0,0,0.08);
    transition: 0.3s;
}

.menu-card:hover {
    transform: translateY(-5px);
    background: linear-gradient(135deg, #6c5ce7, #00cec9);
    color: white;
}

/* BUTTON */
.btn {
    padding: 8px 12px;
    border-radius: 6px;
    border: none;
    color: white;
    cursor: pointer;
    text-decoration: none;
    font-size: 14px;
    display: inline-block;
}

.btn-primary {
    background: linear-gradient(135deg, #6c5ce7, #00cec9);
}

.btn-danger {
    background: #e74c3c;
}

.btn-secondary {
    background: #95a5a6;
}

/* TABLE MODERN */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 15px;
    background: white;
    border-radius: 10px;
    overflow: hidden;
    box-shadow: 0 5px 15px rgba(0,0,0,0.05);
}

thead {
    background: linear-gradient(90deg, #6c5ce7, #00cec9);
    color: white;
}

th, td {
    padding: 12px;
    text-align: left;
}

th {
    text-align: center;
    font-weight: bold;
}

tbody tr {
    border-bottom: 1px solid #eee;
}

tbody tr:hover {
    background: #f9f9f9;
}

/* kolom aksi */
td:last-child {
    text-align: center;
}
</style>
</head>
<body>

<nav class="navbar">
    <div>🚀 E-Commerce MVC</div>
    <div>
        <a href="/">Home</a>
        <a href="/kategori">Kategori</a>
        <a href="/produk">Produk</a>
        <a href="/supplier">Supplier</a>
        <a href="/transaksi">Transaksi</a>
    </div>
</nav>