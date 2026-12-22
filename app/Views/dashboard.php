<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h3>Dashboard</h3>
<p>Selamat datang, <?= esc(session()->get('nama')) ?>!</p>

<div class="row mt-4">

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="text-muted">Total Barang</h5>
                <h2 class="text-primary">
                    <?= esc($totalBarang) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="text-muted">Total Kategori</h5>
                <h2 class="text-success">
                    <?= esc($totalKategori) ?>
                </h2>
            </div>
        </div>
    </div>

    <div class="col-md-4 mb-3">
        <div class="card shadow-sm border-0">
            <div class="card-body">
                <h5 class="text-muted">Total Transaksi</h5>
                <h2 class="text-warning">
                    <?= esc($totalTransaksi) ?>
                </h2>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>
