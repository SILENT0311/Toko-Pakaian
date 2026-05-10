<header class="masthead">
  <div class="container">
    <div class="container">
      <div class="row">
        <div class="col">
          <h1 class="mt-3">Formulir Tambah Pakaian</h1>
          <form action="/Ppakaian/savepakaian" method="POST">
            <?= csrf_field(); ?>
            <div class="row mb-3">
              <label for="kode_pakaian" class="col-sm-2 col-form-label">Kode Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('kode_pakaian')) ? 'is-invalid' : ''; ?>" name="kode_pakaian" id="kode_pakaian" autofocus value="<?= old('kode_pakaian'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('kode_pakaian'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="nama_pakaian" class="col-sm-2 col-form-label">Nama Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('nama_pakaian')) ? 'is-invalid' : ''; ?>" name=" nama_pakaian" id="nama_pakaian" value="<?= old('nama_pakaian'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('nama_pakaian'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="jenis_pakaian" class="col-sm-2 col-form-label">Jenis Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('jenis_pakaian')) ? 'is-invalid' : ''; ?>" name="jenis_pakaian" id="jenis_pakaian" value="<?= old('jenis_pakaian'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('jenis_pakaian'); ?>
                </div>
              </div>
            </div>
            <div class="row mb-3">
              <label for="harga_pakaian" class="col-sm-2 col-form-label">Harga Pakaian</label>
              <div class="col-sm-10">
                <input type="text" class="form-control <?= ($validation->hasError('harga_pakaian')) ? 'is-invalid' : ''; ?>" name="harga_pakaian" id="harga_pakaian" value="<?= old('harga_pakaian'); ?>">
                <div class="invalid-feedback">
                  <?= $validation->getError('harga_pakaian'); ?>
                </div>
              </div>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
          </form>
        </div>
      </div>
    </div>
  </div>
  <br><br><br><br><br><br><br><br><br>
</header>