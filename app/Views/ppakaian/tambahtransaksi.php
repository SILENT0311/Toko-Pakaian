<header class="masthead">
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="mt-3">Formulir Tambah Transaksi Pembelian</h1>
                    <form action="/Ppakaian/savetransaksi" method="POST">
                        <?= csrf_field(); ?>
                        <div class="row mb-3">
                            <label for="kode_pembeli" class="col-sm-2 col-form-label">Kode Pembeli</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control <?= ($validation->hasError('kode_pembeli')) ? 'is-invalid' : ''; ?>" name="kode_pembeli" id="kode_pembeli" autofocus value="<?= old('kode_pembeli'); ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('kode_pembeli'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kode_pakaian" class="col-sm-2 col-form-label">Kode Pakaian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control <?= ($validation->hasError('kode_pakaian')) ? 'is-invalid' : ''; ?>" name=" kode_pakaian" id="kode_pakaian" value="<?= old('kode_pakaian'); ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('kode_pakaian'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="nama" class="col-sm-2 col-form-label">Nama Pembeli</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control <?= ($validation->hasError('nama')) ? 'is-invalid' : ''; ?>" name=" nama" id="nama" value="<?= old('nama'); ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('nama'); ?>
                                </div>
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="qty" class="col-sm-2 col-form-label">Jumlah Pembelian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control <?= ($validation->hasError('qty')) ? 'is-invalid' : ''; ?>" name="qty" id="qty" value="<?= old('qty'); ?>">
                                <div class="invalid-feedback">
                                    <?= $validation->getError('qty'); ?>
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