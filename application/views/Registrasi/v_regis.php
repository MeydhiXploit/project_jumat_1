<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Registrasi</h1>
    </div>
    <?php if (!empty($this->session->flashdata('pesan'))) : ?>
        <div class="alert alert-success" role="alert">
            <?= $this->session->flashdata('pesan'); ?>
        </div>
    <?php endif; ?>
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
        <div class="card-header py-3">
            <a class="btn btn-primary btn-sm" href="<?= base_url('index.php/registrasi/frmRegistrasi') ?>">Tambah Produk</a>
        </div>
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
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    </tfoot>
                    <tbody>
                        <?php $no = 0;
                        foreach ($regis as $dtRegis) : ?>
                            <tr>
                                <td><?= ++$no; ?></td>
                                <td><?= $dtRegis->nama_lengkap; ?></td>
                                <td><?= $dtRegis->alamat; ?></td>
                                <td><?= $dtRegis->no_telp; ?></td>
                                <td><?= $dtRegis->email; ?></td>
                                <td>
                                    <a class="btn btn-info btn-sm" title="Ubah Registrasi" href="<?= base_url('index.php/registrasi/ubahFrmRegistrasi/') ?><?= $dtRegis->id_registrasi ?>"><i class="fas fa-check"></i></a>
                                    <a class="btn btn-danger btn-sm" title="Hapus Registrasi" href="<?= base_url('index.php/registrasi/hapusRegistrasi/') ?><?= $dtRegis->id_registrasi ?>"><i class="fas fa-trash"></i></a>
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