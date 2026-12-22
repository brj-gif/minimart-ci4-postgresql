<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Detail Transaksi</h3>
            <p class="text-muted mb-0">
                Informasi lengkap transaksi penjualan.
            </p>
        </div>

        <a href="<?= base_url('riwayat') ?>" class="btn btn-secondary">
            Kembali
        </a>
    </div>

    <div class="card shadow-sm mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <strong>Kode Transaksi</strong>
                    <p><?= esc($transaksi['kode_transaksi']) ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Tanggal</strong>
                    <p>
                        <?= date('d-m-Y H:i', strtotime($transaksi['tanggal'])) ?>
                    </p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Nama Kasir</strong>
                    <p><?= esc($transaksi['nama_kasir']) ?></p>
                </div>

                <div class="col-md-6 mb-3">
                    <strong>Total Belanja</strong>
                    <p>
                        Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <div class="card shadow-sm">
        <div class="card-header">
            <h5 class="mb-0">Barang yang Dibeli</h5>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Kode Barang</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php foreach ($detail as $i => $d): ?>
                            <tr>
                                <td><?= $i + 1 ?></td>
                                <td><?= esc($d['kode_barang']) ?></td>
                                <td><?= esc($d['nama_barang']) ?></td>
                                <td>
                                    Rp <?= number_format($d['harga'], 0, ',', '.') ?>
                                </td>
                                <td><?= esc($d['jumlah']) ?></td>
                                <td>
                                    Rp <?= number_format($d['subtotal'], 0, ',', '.') ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <hr>

            <div class="row justify-content-end">
                <div class="col-md-5">
                    <div class="d-flex justify-content-between mb-2">
                        <strong>Total:</strong>
                        <span>
                            Rp <?= number_format($transaksi['total'], 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between mb-2">
                        <strong>Bayar:</strong>
                        <span>
                            Rp <?= number_format($transaksi['bayar'], 0, ',', '.') ?>
                        </span>
                    </div>

                    <div class="d-flex justify-content-between">
                        <strong>Kembalian:</strong>
                        <span class="text-success fw-bold">
                            Rp <?= number_format($transaksi['kembalian'], 0, ',', '.') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?= $this->endSection() ?>