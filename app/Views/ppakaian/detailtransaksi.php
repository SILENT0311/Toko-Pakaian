<header class="masthead">
  <div class="container">
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <center>
            <div class="card text-bg-primary mb-6" style="max-width: 30rem;" align="center">
              <div class="card-header">
                <h1> Detail Transaksi Pembelian</h1>
              </div>
              <div class="card-body">
                <h5 class="card-title">Kode Pembeli : <?= $trans['kode_pembeli']; ?></h5>
                <p class="card-text">Kode Pakaian : <?= $trans['kode_pakaian']; ?></p>
                <p class="card-text">Nama Pembeli : <?= $trans['nama']; ?></p>
                <p class="card-text">Jumlah Pembelian : <?= $trans['qty']; ?></p>
                <br>
                <a href="/Ppakaian/edittransaksi/<?= $trans['kode_pembeli']; ?>" class="btn btn-outline-light">Edit Transaksi</a><br>
                <br>
                <a href="/Ppakaian/deletetrans/<?= $trans['kode_pembeli']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Transaksi</a><br>
                <br>
                <a href="/Ppakaian/tlaptrans" class="btn btn-outline-success">Kembali</a>
              </div>
            </div>
          </center>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br>
</header>