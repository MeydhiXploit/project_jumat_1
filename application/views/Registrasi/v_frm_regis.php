<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Registrasi</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form action="<?= base_url('index.php/registrasi/simpanRegis') ?>" enctype="multipart/form-data" method="post">
                        <div class="form-group">
                            <label for="">Nama Lengkap</label>
                            <input type="text" required name="nama_lengkap" class="form-control" id="">
                        </div>
                        <div class="form-group">
                            <label for="">Password</label>
                            <input required name="password" type="password" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Alamat</label>
                            <input required type="text" name="alamat" class="form-control" id="">
                        </div>
                        <div class="form-group">
                            <label for="">No telpon</label>
                            <input required type="text" name="no_telp" class="form-control">
                        </div>
                        <div class="form-group">
                            <label for="">Email</label>
                            <input required type="text" name="email" class="form-control">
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