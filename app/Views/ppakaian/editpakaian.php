<header class="masthead">
  <div class="container">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Edit Pakaian</h1>
          <form action="/Ppakaian/editpakaian/<?= $pakaian['kode_pakaian']; ?>" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="kode_pakaian" class="col-sm-2 col-form-label">Kode Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="kode_pakaian" id="kode_pakaian" autofocus value="<?= $pakaian['kode_pakaian']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama_pakaian" class="col-sm-2 col-formlabel">Nama Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name=" nama_pakaian" id="nama_pakaian" value="<?= $pakaian['nama_pakaian']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="jenis_pakaian" class="col-sm-2 col-form-label">Jenis Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="jenis_pakaian" id="jenis_pakaian" value="<?= $pakaian['jenis_pakaian']; ?>">
              </div>
            </div>
            <div class="row mb-3">
              <label for="harga_pakaian" class="col-sm-2 col-formlabel">Harga Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control" name="harga_pakaian" id="harga_pakaian" value="<?= $pakaian['harga_pakaian']; ?>">
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Ubah Data</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br>
</header>