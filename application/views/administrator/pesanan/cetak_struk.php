<div class="content-wrapper">
  <section class="content pt-3">
    <div class="container-fluid">
      <div class="card">
        <div class="card-body">
          <h4><strong>Struk Pesanan #<?= htmlspecialchars(isset($pesanan['id_pesanan']) ? $pesanan['id_pesanan'] : '-') ?></strong></h4>
          <p><strong>Tanggal:</strong> <?= htmlspecialchars(isset($pesanan['tanggal_pesanan']) ? $pesanan['tanggal_pesanan'] : '-') ?></p>
          <p><strong>Pelanggan:</strong> <?= htmlspecialchars(isset($pesanan['nama_pelanggan']) ? $pesanan['nama_pelanggan'] : '-') ?></p>
          <p><strong>Alamat:</strong> <?= htmlspecialchars((isset($pesanan['alamat']) ? $pesanan['alamat'] : '-') . ', ' . (isset($pesanan['kota']) ? $pesanan['kota'] : '')) ?></p>
          <p><strong>Status:</strong> <?= htmlspecialchars(isset($pembayaran['status']) ? $pembayaran['status'] : 'Menunggu Pembayaran') ?></p>

          <table class="table table-bordered">
            <thead>
              <tr>
                <th>No</th>
                <th>Produk</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Subtotal</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1; $hitung = 0;
              foreach ($items as $item) :
                $harga = (int) (isset($item['harga']) ? $item['harga'] : 0);
                $jumlah = (int) (isset($item['jumlah']) ? $item['jumlah'] : 0);
                $sub = $harga * $jumlah;
                $hitung += $sub; ?>
                <tr>
                  <td><?= $no++ ?></td>
                  <td><?= htmlspecialchars(isset($item['nama_produk']) ? $item['nama_produk'] : '-') ?></td>
                  <td>Rp. <?= number_format($harga) ?></td>
                  <td><?= $jumlah ?></td>
                  <td>Rp. <?= number_format($sub) ?></td>
                </tr>
              <?php endforeach; ?>
            </tbody>
            <tfoot>
              <tr>
                <td colspan="4" class="text-right"><strong>Total</strong></td>
                <td><strong>Rp. <?= number_format(isset($pesanan['total_pesanan']) ? $pesanan['total_pesanan'] : $hitung) ?></strong></td>
              </tr>
            </tfoot>
          </table>

          <a href="<?= base_url('admin/pesanan') ?>" class="btn btn-secondary">Kembali</a>
          <button onclick="window.print()" class="btn btn-success">Cetak</button>
        </div>
      </div>
    </div>
  </section>
</div>