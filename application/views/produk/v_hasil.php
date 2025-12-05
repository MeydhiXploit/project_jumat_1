<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Produk</h1>
    <div class="row">
        <div class="col-md-6">
            <form class="form-inline mr-auto w-100 navbar-search">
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
                        </tr>
                    </thead>
                    </tfoot>
                    <tbody>
                        <?php $no = 0;
                        foreach ($hasil_cari as $dtProduk) : ?>
                            <tr>
                                <td><?= ++$no; ?></td>
                                <td><?= $dtProduk->nama_kategori; ?></td>
                                <td><?= $dtProduk->nama_produk; ?></td>
                                <td><?= $dtProduk->stock_produk; ?></td>
                                <td><?= $dtProduk->harga_satuan; ?></td>
                                <td><?= $dtProduk->foto; ?></td>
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