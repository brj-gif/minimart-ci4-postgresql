<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h3>Edit Barang</h3>
<p class="text-muted">Ubah informasi barang MiniMart.</p>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('barang/update/' . $item['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Kode Barang</label>
                <input type="text" name="kode_barang" class="form-control"
                    value="<?= old('kode_barang', $item['kode_barang']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nama Barang</label>
                <input type="text" name="nama_barang" class="form-control"
                    value="<?= old('nama_barang', $item['nama_barang']) ?>" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Kategori</label>
                <select name="kategori_id" class="form-select" required>
                    <?php foreach ($kategori as $kat): ?>
                        <option value="<?= $kat['id'] ?>"
                            <?= old('kategori_id', $item['kategori_id']) == $kat['id'] ? 'selected' : '' ?>>
                            <?= esc($kat['nama_kategori']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Harga</label>
                <input type="number" name="harga" class="form-control"
                    value="<?= old('harga', $item['harga']) ?>" min="1" step="0.01" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Stok</label>
                <input type="number" name="stok" class="form-control"
                    value="<?= old('stok', $item['stok']) ?>" min="0" required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="<?= base_url('barang') ?>" class="btn btn-secondary">Kembali</a>
        </form>

    </div>
</div>

<?= $this->endSection() ?>