<style>
.product-img {
    width: 60px;
    height: auto;
}

.qty-control {
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.qty-btn {
    width: 30px;
    height: 30px;
    text-align: center;
    padding: 0;
}
</style>

<div class="container mb-3 mt-4">
    <h2 class="mb-4">Histori Pesanan</h2>
    <?php if ($this->session->flashdata('message')): ?>
    <?= $this->session->flashdata('message'); ?>
    <?php endif; ?>

    <?php foreach ($pesanan as $order): ?>
    <div class="card mb-4">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <strong class="text-primary">Pesanan #<?= $order['id_pesanan'] ?></strong><br>
                <small class="text-muted">
                    Tanggal: <?= date('d-m-Y H:i', strtotime($order['tanggal_pesanan'])) ?>
                </small>
            </div>
            <span class="badge bg-primary"><?= count($order['produk']) ?> jenis produk</span>
        </div>

        <div class="card-body">
            <div class="table-responsive">
                <table class="table align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th scope="col">Produk</th>
                            <th scope="col">Harga</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($order['produk'] as $item): ?>
                            <?php $harga = isset($item['harga']) ? $item['harga'] : 0; ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <img src="<?= $item['gambar'] ?>"
                                            alt="<?= htmlspecialchars($item['nama_produk']) ?>" class="me-3 product-img">
                                        <div>
                                            <strong><?= htmlspecialchars($item['nama_produk']) ?></strong>
                                        </div>
                                    </div>
                                </td>
                                <td>Rp <?= number_format($harga) ?></td>
                                <td>
                                    <span><?= $item['jumlah'] ?></span>
                                </td>
                                <td>Rp <?= number_format($harga * $item['jumlah']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <div>
                <small class="text-muted">Total Pesanan</small><br>
                <strong class="text-primary">Rp <?= number_format($order['total_pesanan']) ?></strong>
            </div>
           <div>
    <?php if (isset($order['status_pembayaran']) &&
              $order['status_pembayaran'] == 'Bayar'): ?>

        <button class="btn btn-secondary btn-sm" disabled>
            Sudah Bayar
        </button>

    <?php else: ?>

        <a href="<?= base_url('pembayaran/' . $order['id_pesanan']) ?>"
           class="btn btn-success btn-sm">
            Bayar Pesanan
        </a>

    <?php endif; ?>
</div>
        </div>
    </div>
    <?php endforeach; ?>
</div>