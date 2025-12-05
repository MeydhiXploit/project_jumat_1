<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Registrasi</h1>
    <div class="row">
        <div class="col-md-6">
            <form action="<?= base_url('index.php/registrasi/hasilCari') ?>" method="post" class="form-inline mr-auto w-100 navbar-search">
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
                            <th>Nama Lengkap</th>
                            <th>Alamat</th>
                            <th>No Telpon</th>
                            <th>Email</th>
                        </tr>
                    </thead>
                    </tfoot>
                    <tbody>
                        <?php $no = 0;
                        foreach ($hasil_cari as $dtRegis) : ?>
                            <tr>
                                <td><?= ++$no; ?></td>
                                <td><?= $dtRegis->nama_lengkap; ?></td>
                                <td><?= $dtRegis->alamat; ?></td>
                                <td><?= $dtRegis->no_telp; ?></td>
                                <td><?= $dtRegis->email; ?></td>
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