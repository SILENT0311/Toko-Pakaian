<header class="masthead">
  <div class="container">
    <div class="container">
      <div class="row">
        <div class="col">
          <?php if (session()->getFlashdata('pesan')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('pesan'); ?>
            </div>
          <?php endif; ?>
          <?php if (session()->getFlashdata('hapus')) : ?>
            <div class="alert alert-success" role="alert">
              <?= session()->getFlashdata('hapus'); ?>
            </div>
          <?php endif; ?>
          <h1> Laporan Transaksi Pembelian</h1>
          <table class="table table-striped table-hover">
            <thead>
              <tr class="table-primary">
                <th scope="col">No</th>
                <th scope="col">Kode Pembeli</th>
                <th scope="col">Kode Pakaian</th>
                <th scope="col">Nama Pembeli</th>
                <th scope="col">Nama Pakaian</th>
                <th scope="col">QTY</th>
                <th scope="col">Harga Pakaian</th>
                <th scope="col">Total Harga</th>
                <th scope="col">Aksi</th>
              </tr>
            </thead>
            <tbody>
              <?php $no = 1;
              $ts = 0;
              foreach ($pakaian as $r) :
                $tots = $r->harga_pakaian * $r->qty;
                $ts = $ts + $tots;
              ?> <tr class="table-primary">
                  <th scope="row"><?= $no++; ?></th>
                  <td><?= $r->kode_pembeli; ?></td>
                  <td><?= $r->kode_pakaian; ?></td>
                  <td><?= $r->nama; ?></td>
                  <td><?= $r->nama_pakaian; ?></td>
                  <td><?= $r->qty; ?></td>
                  <td><?= $r->harga_pakaian; ?></td>
                  <td><?= $tots; ?></td>
                  <th scope="col"><a href="detailtrans/<?= $r->kode_pembeli; ?>" class="btn btn-outline-secondary">Detail</></button></th>
                </tr>
              <?php endforeach; ?>
              <tr class="table-primary">
                <td colspan="7">Total Pendapatan Penjualan Pakaian :</td>
                <th><?= $ts; ?></th>
                <th></th>
              </tr>
            </tbody>
          </table>
          <a href="/Ppakaian/tambahtrans" class="btn btn-outline-primary">Tambah Data Transaksi</a>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br>
</header>