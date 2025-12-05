<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Produk</h1>
    </div>
    <?php if (!empty($this->session->flashdata('pesan'))) : ?>
        <div class="alert alert-success" role="alert">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>
    <div class="row">
        <div class="col-md-6">
            <form action="<?= base_url('index.php/produk/hasilCari') ?>" method="post" class="form-inline mr-auto w-100 navbar-search">
                <div class="input-group">
                    <input name="hasil_cari" type="text" class="form-control bg-light border-0 small" placeholder="Search for..." aria-label="Search" aria-describedby="basic-addon2">
                    <div class="input-group-append">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search fa-sm"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <a class="btn btn-primary btn-sm" href="<?= base_url('index.php/produk/frmProduk') ?>">Tambah Produk</a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Nama Produk</th>
                            <th>Stock Produk</th>
                            <th>Harga Satuan</th>
                            <th>Foto</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    </tfoot>
                    <tbody>
                        <?php $no = 0;
                        foreach ($produk as $dtProduk) : ?>
                            <tr>
                                <td><?= ++$no; ?></td>
                                <td><?= $dtProduk->nama_kategori; ?></td>
                                <td><?= $dtProduk->nama_produk; ?></td>
                                <td><?= $dtProduk->stock_produk; ?></td>
                                <td><?= $dtProduk->harga_satuan; ?></td>
                                <td><?= $dtProduk->foto; ?></td>
                                <td>
                                    <a class="btn btn-info btn-sm" title="Ubah Produk" href="<?= base_url('index.php/produk/ubahFrmProduk/') ?><?= $dtProduk->id_produk ?>"><i class="fas fa-check"></i></a>
                                    <a class="btn btn-danger btn-sm" title="Hapus Produk" href="<?= base_url('index.php/produk/hapusProduk/') ?><?= $dtProduk->id_produk ?>"><i class="fas fa-trash"></i></a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->