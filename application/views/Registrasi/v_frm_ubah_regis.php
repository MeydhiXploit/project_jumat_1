<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Form Ubah Register</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="<?= base_url('index.php/registrasi/simpanFrmUbah') ?>" enctype="multipart/form-data" method="post">
                        <div class="form-group">
                            <label for="">Nama Lengkap</label>
                            <input type="text" value="<?= $registrasi->nama_lengkap; ?>" name="nama_lengkap" class="form-control" id="">
                            <input type="hidden" value="<?= $registrasi->id_registrasi; ?>" name="id_registrasi" class="form-control" id="">
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <input name="password" value="<?= $registrasi->password; ?>" type="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Alamat</label>
                            <input type="text" value="<?= $registrasi->alamat; ?>" name="alamat" class="form-control" id="">
                        </div>
                        <div class="form-group">
                            <label for="">No telpon</label>
                            <input type="text" value="<?= $registrasi->no_telp; ?>" name="no_telp" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Email</label>
                            <input type="text" value="<?= $registrasi->email; ?>" name="email" class="form-control">
                        </div>
                        <hr>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-sm">Tambah Registrasi</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

</div>
<!-- /.container-fluid -->

</div>
<!-- End of Main Content -->