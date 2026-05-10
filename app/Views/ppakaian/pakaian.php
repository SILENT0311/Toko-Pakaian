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
                    <h1>Informasi Pakaian Di Toko</h1>
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr class="table-primary">
                                <th scope="col">No</th>
                                <th scope="col">Kode Pakaian</th>
                                <th scope="col">Nama Pakaian</th>
                                <th scope="col">Jenis Pakaian</th>
                                <th scope="col">Harga Pakaian</th>
                                <th scope="col">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 1; ?>
                            <?php foreach ($pakaian as $r) : ?>
                                <tr class="table-primary">
                                    <th scope="row"><?= $no++; ?></th>
                                    <td><?= $r['kode_pakaian']; ?></td>
                                    <td><?= $r['nama_pakaian']; ?></td>
                                    <td><?= $r['jenis_pakaian']; ?></td>
                                    <td><?= $r['harga_pakaian']; ?></td>
                                    <th scope="col"><a href="detail/<?= $r['kode_pakaian']; ?>" class="btn btn-outline-secondary">Detail</></button></th>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    <a href="/Ppakaian/tambahpakaian" class="btn btn-outline-primary">Tambah Data</a>
                </div>
            </div>
        </div>
    </div>
    <br><br><br><br><br><br><br><br><br>
</header>