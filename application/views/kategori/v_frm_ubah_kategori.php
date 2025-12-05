<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Kategori</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-4">
                    <form action="<?= base_url('index.php/kategori/simpanFrmUbahKategori') ?>" method="post" enctype="multipart/form-data">
                        <div class="form-group">
                            <label for="">Nama Kategori</label>
                            <input type="text" value="<?= $kategori->nama_kategori ?>" name="nama_kategori" class="form-control">
                            <input type="hidden" name="id_kategori" value="<?= $kategori->id_kategori ?>">
                        </div>
                        <div class="form-group">
                            <label for="">Image</label>
                            <input type="file" value="<?= $kategori->foto ?>" name="gambar" class="form-control">
                        </div>
                        <div class="col-md-6">
                            <img src="<?= base_url() ?>dokumen/<?= $kategori->foto ?>" width="100px" alt="">
                        </div>
                        <hr>
                        <div class="form-group">
                            <button type="submit" class="btn btn-primary btn-sm">Simpan</button>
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