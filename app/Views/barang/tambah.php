<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h3>Tambah Barang</h3>
<p class="text-muted">Masukkan informasi barang baru.</p>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('barang/simpan') ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control"
                    value="<?= old('kode_barang') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                    value="<?= old('nama_barang') ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <option value="">-- Pilih Kategori --</option>
                    <?php foreach ($kategori as $item): ?>
                        <option value="<?= $item['id'] ?>"
                            <?= old('kategori_id') == $item['id'] ? 'selected' : '' ?>>
                            <?= esc($item['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                    value="<?= old('harga') ?>" min="1" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                    value="<?= old('stok') ?>" min="0" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="<?= base_url('barang') ?>" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

<?= $this->endSection() ?>