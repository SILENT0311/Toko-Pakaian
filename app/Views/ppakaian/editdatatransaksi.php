<header class="masthead">
    <div class="container">
        <div class="container">
            <div class="row">
                <div class="col">
                    <h1 class="mt-3">Formulir Edit Data Transaksi Pembeli</h1>
                    <form action="/Ppakaian/editdatatransaksi/<?= $trans['kode_pembeli']; ?>" method="POST">
                        <?= csrf_field(); ?>
                        <div class="row mb-3">
                            <label for="kode_pembeli" class="col-sm-2 col-form-label">Kode Pembeli</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="kode_pembeli" id="kode_pembeli" autofocus value="<?= $trans['kode_pembeli']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="kode_pakaian" class="col-sm-2 col-formlabel">Kode Pakaian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="kode_pakaian" id="kode_pakaian" value="<?= $trans['kode_pakaian']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="nama" class="col-sm-2 col-formlabel">Nama Pembeli</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="nama" id="nama" value="<?= $trans['nama']; ?>">
                            </div>
                        </div>
                        <div class="row mb-3">
                            <label for="qty" class="col-sm-2 col-form-label">Jumlah Pembelian</label>
                            <div class="col-sm-10">
                                <input type="text" class="form-control" name="qty" id="qty" value="<?= $trans['qty']; ?>">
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