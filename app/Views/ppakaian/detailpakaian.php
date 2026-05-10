<header class="masthead">
  <div class="container">
    <div class="container">
      <div class="row mt-4">
        <div class="col">
          <center>
            <div class="card text-bg-primary mb-6" style="max-width: 30rem;" align="center">
              <div class="card-header">
                <h1>Detail Pakaian</h1>
              </div>
              <div class="card-body">
                <h5 class="card-title">Kode Pakaian : <?= $pakaian['kode_pakaian']; ?></h5>
                <p class="card-text">Nama Pakaian : <?= $pakaian['nama_pakaian']; ?></p>
                <p class="card-text">Jenis Pakaian : <?= $pakaian['jenis_pakaian']; ?></p>
                <p class="card-text">Harga Pakaian : <?= $pakaian['harga_pakaian']; ?></p>
                <br>
                <a href="/Ppakaian/edit/<?= $pakaian['kode_pakaian']; ?>" class="btn btn-outline-light">Edit Pakaian</a><br>
                <br>
                <a href="/Ppakaian/delete/<?= $pakaian['kode_pakaian']; ?>" class="btn btn-outline-danger" onclick="return confirm('Apakah Yakin Data di Hapus?');">Hapus Pakaian</a><br>
                <br>
                <a href="/Ppakaian/isipakaian" class="btn btn-outline-success">Kembali</a>
              </div>
          </center>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br>
</header>