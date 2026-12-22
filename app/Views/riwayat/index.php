<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3>Riwayat Transaksi</h3>
            <p class="text-muted mb-0">
                Daftar seluruh transaksi penjualan MiniMart.
            </p>
        </div>
        <a href="<?= base_url('transaksi') ?>" class="btn btn-primary">
            + Transaksi Baru
        </a>
    </div>

    <div class="card shadow-sm">
        <div class="card-body">
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= esc(session()->getFlashdata('success')) ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= esc(session()->getFlashdata('error')) ?>
                </div>
            <?php endif; ?>
            
            <?php if (empty($transaksi)): ?>
                <div class="alert alert-info mb-0">
                    Belum ada transaksi penjualan.
                </div>
            <?php else: ?>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>No</th>
                                <th>Kode Transaksi</th>
                                <th>Tanggal</th>
                                <th>Kasir</th>
                                <th>Total</th>
                                <th>Bayar</th>
                                <th>Kembalian</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php foreach ($transaksi as $i => $t): ?>
                                <tr>
                                    <td><?= $i + 1 ?></td>
                                    <td><?= esc($t['kode_transaksi']) ?></td>
                                    <td>
                                        <?= date('d-m-Y H:i', strtotime($t['tanggal'])) ?>
                                    </td>
                                    <td><?= esc($t['nama_kasir']) ?></td>
                                    <td>
                                        Rp <?= number_format($t['total'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        Rp <?= number_format($t['bayar'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        Rp <?= number_format($t['kembalian'], 0, ',', '.') ?>
                                    </td>
                                    <td>
                                        <a href="<?= base_url('riwayat/detail/' . $t['id']) ?>"
                                            class="btn btn-sm btn-info text-white">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            <?php endif; ?>

        </div>
    </div>
</div>

<?= $this->endSection() ?>