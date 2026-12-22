<?= $this->extend('layouts/main') ?>

<?= $this->section('content') ?>

<h3>Transaksi Penjualan</h3>
<p class="text-muted">Pilih barang dan masukkan jumlah pembelian.</p>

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

<div class="card shadow-sm border-0 mb-4">
    <div class="card-body">

        <form id="formKeranjang">
            <div class="row align-items-end">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Pilih Barang</label>
                    <select id="barang" class="form-select" required>
                        <option value="">-- Pilih Barang --</option>

                        <?php foreach ($barang as $item): ?>
                            <option
                                value="<?= $item['id'] ?>"
                                data-nama="<?= esc($item['nama_barang']) ?>"
                                data-harga="<?= $item['harga'] ?>"
                                data-stok="<?= $item['stok'] ?>">

                                <?= esc($item['kode_barang']) ?> -
                                <?= esc($item['nama_barang']) ?> |
                                Rp <?= number_format($item['harga'], 0, ',', '.') ?> |
                                Stok: <?= $item['stok'] ?>

                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3 mb-3">
                    <label class="form-label">Jumlah</label>
                    <input type="number" id="jumlah" class="form-control"
                        min="1" value="1" required>
                </div>

                <div class="col-md-3 mb-3">
                    <button type="button" id="btnTambah"
                        class="btn btn-primary w-100">
                        + Tambah Barang
                    </button>
                </div>

            </div>
        </form>

    </div>
</div>

<div class="card shadow-sm border-0">
    <div class="card-body">

        <h5 class="mb-3">Keranjang Belanja</h5>

        <form action="<?= base_url('transaksi/simpan') ?>" method="post" id="formTransaksi">
            <?= csrf_field() ?>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>No</th>
                            <th>Nama Barang</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody id="keranjang">
                        <tr>
                            <td colspan="6" class="text-center text-muted">
                                Keranjang masih kosong.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <input type="hidden" name="items" id="items">

            <div class="row justify-content-end mt-4">
                <div class="col-md-4">

                    <div class="mb-3">
                        <label class="form-label">Total Belanja</label>
                        <input type="text" id="totalTampil"
                            class="form-control" value="Rp 0" readonly>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Uang Bayar</label>
                        <input type="number" name="bayar" id="bayar"
                            class="form-control" min="0" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Kembalian</label>
                        <input type="text" id="kembalian"
                            class="form-control" value="Rp 0" readonly>
                    </div>

                    <button type="submit" class="btn btn-success w-100">
                        Simpan Transaksi
                    </button>

                </div>
            </div>

        </form>

    </div>
</div>

<script>
    let keranjang = [];

    const formatRupiah = angka =>
        'Rp ' + Number(angka).toLocaleString('id-ID');

    function renderKeranjang() {
        const tbody = document.getElementById('keranjang');
        tbody.innerHTML = '';

        let total = 0;

        if (keranjang.length === 0) {
            tbody.innerHTML = `
                <tr>
                    <td colspan="6" class="text-center text-muted">
                        Keranjang masih kosong.
                    </td>
                </tr>`;
        }

        keranjang.forEach((item, index) => {
            const subtotal = item.harga * item.jumlah;
            total += subtotal;

            tbody.innerHTML += `
                <tr>
                    <td>${index + 1}</td>
                    <td>${item.nama}</td>
                    <td>${formatRupiah(item.harga)}</td>
                    <td>${item.jumlah}</td>
                    <td>${formatRupiah(subtotal)}</td>
                    <td>
                        <button type="button"
                            class="btn btn-danger btn-sm"
                            onclick="hapusBarang(${index})">
                            Hapus
                        </button>
                    </td>
                </tr>`;
        });

        document.getElementById('totalTampil').value = formatRupiah(total);
        document.getElementById('items').value = JSON.stringify(keranjang);

        hitungKembalian();
    }

    document.getElementById('btnTambah').addEventListener('click', function() {
        const select = document.getElementById('barang');
        const option = select.options[select.selectedIndex];
        const jumlah = parseInt(document.getElementById('jumlah').value);

        if (!select.value || !jumlah || jumlah < 1) {
            alert('Pilih barang dan masukkan jumlah yang valid!');
            return;
        }

        const id = parseInt(select.value);
        const stok = parseInt(option.dataset.stok);
        const harga = Number(option.dataset.harga);

        const existing = keranjang.find(item => item.id === id);
        const jumlahBaru = (existing ? existing.jumlah : 0) + jumlah;

        if (jumlahBaru > stok) {
            alert('Jumlah melebihi stok yang tersedia!');
            return;
        }

        if (existing) {
            existing.jumlah = jumlahBaru;
        } else {
            keranjang.push({
                id: id,
                nama: option.dataset.nama,
                harga: harga,
                jumlah: jumlah
            });
        }

        select.value = '';
        document.getElementById('jumlah').value = 1;

        renderKeranjang();
    });

    function hapusBarang(index) {
        keranjang.splice(index, 1);
        renderKeranjang();
    }

    function hitungKembalian() {
        const total = keranjang.reduce(
            (sum, item) => sum + (item.harga * item.jumlah), 0
        );

        const bayar = Number(document.getElementById('bayar').value) || 0;
        const kembalian = bayar - total;

        document.getElementById('kembalian').value =
            formatRupiah(Math.max(0, kembalian));
    }

    document.getElementById('bayar').addEventListener('input', hitungKembalian);

    document.getElementById('formTransaksi').addEventListener('submit', function(e) {
        const total = keranjang.reduce(
            (sum, item) => sum + (item.harga * item.jumlah), 0
        );

        const bayar = Number(document.getElementById('bayar').value) || 0;

        if (keranjang.length === 0) {
            e.preventDefault();
            alert('Keranjang masih kosong!');
            return;
        }

        if (bayar < total) {
            e.preventDefault();
            alert('Uang pembayaran kurang!');
            return;
        }
    });
</script>

<?= $this->endSection() ?>