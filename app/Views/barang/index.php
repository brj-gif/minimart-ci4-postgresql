<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3>Data Barang</h3>
        <p class="text-muted">Kelola stok dan informasi barang MiniMart.</p>
    </div>

    <a href="<?= base_url('barang/tambah') ?>" class="btn btn-primary">
        + Tambah Barang
    </a>
</div>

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

<div class="card shadow-sm border-0">
    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($barang)): ?>
                        <?php $no = 1; ?>
                        <?php foreach ($barang as $item): ?>
                            <tr>
                                <td><?= $no++ ?></td>
                                <td><?= esc($item['kode_barang']) ?></td>
                                <td><?= esc($item['nama_barang']) ?></td>
                                <td><?= esc($item['nama_kategori']) ?></td>
                                <td>Rp <?= number_format($item['harga'], 0, ',', '.') ?></td>
                                <td><?= esc($item['stok']) ?></td>
                                <td>
                                    <a href="<?= base_url('barang/edit/' . $item['id']) ?>"
                                        class="btn btn-warning btn-sm">
                                        Edit
                                    </a>

                                    <form action="<?= base_url('barang/hapus/' . $item['id']) ?>"
                                        method="post"
                                        class="d-inline"
                                        onsubmit="return confirm('Yakin ingin menghapus barang ini?')">

                                        <?= csrf_field() ?>

                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="text-center">
                                Belum ada data barang.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<?= $this->endSection() ?>