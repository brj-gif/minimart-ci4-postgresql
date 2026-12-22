<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h3>Edit Kategori</h3>
<p class="text-muted">Ubah informasi kategori barang.</p>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <?php if (session()->getFlashdata('errors')): ?>
            <div class="alert alert-danger">
                <?php foreach (session()->getFlashdata('errors') as $error): ?>
                    <div><?= esc($error) ?></div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>

        <form action="<?= base_url('kategori/update/' . $item['id']) ?>" method="post">
            <?= csrf_field() ?>

            <div class="mb-3">
                <label class="form-label">Nama Kategori</label>
                <input
                    type="text"
                    name="nama_kategori"
                    class="form-control"
                    value="<?= old('nama_kategori', $item['nama_kategori']) ?>"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">
                Simpan Perubahan
            </button>

            <a href="<?= base_url('kategori') ?>" class="btn btn-secondary">
                Kembali
            </a>
        </form>

    </div>
</div>

<?= $this->endSection() ?>