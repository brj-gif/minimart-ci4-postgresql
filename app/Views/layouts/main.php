<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title ?? 'MiniMart') ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            background-color: #f4f6f9;
        }

        .sidebar {
            min-height: 100vh;
            background-color: #212529;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 12px 20px;
        }

        .sidebar a:hover {
            color: white;
            background-color: #343a40;
        }

        .content {
            padding: 25px;
        }
    </style>
</head>
<body>

<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-2 sidebar p-0">
            <h4 class="text-white text-center py-4">MiniMart</h4>

            <a href="<?= base_url('dashboard') ?>">Dashboard</a>
            <a href="<?= base_url('kategori') ?>">Data Kategori</a>
            <a href="<?= base_url('barang') ?>">Data Barang</a>
            <a href="<?= base_url('transaksi') ?>">Transaksi</a>
            <a href="<?= base_url('riwayat') ?>">Riwayat Transaksi</a>
            <a href="<?= base_url('logout') ?>">Logout</a>
        </div>

        <!-- Main Content -->
        <div class="col-md-10">

            <nav class="navbar bg-white shadow-sm px-4">
                <span class="navbar-brand mb-0 h5">
                    Sistem Penjualan Minimarket
                </span>
                <span class="text-muted">
                    Administrator
                </span>
            </nav>

            <main class="content">
                <?= $this->renderSection('content') ?>
            </main>

        </div>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
