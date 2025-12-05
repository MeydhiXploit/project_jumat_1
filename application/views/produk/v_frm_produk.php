<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Form Produk</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form method="post" enctype="multipart/form-data" action="<?= base_url('index.php/produk/simpanProduk') ?>">
                        <div class="form-group">
                            <label for="">Pilih Kategori</label>
                            <select class="form-control" name="id_kategori" id="">
                                <option value="">Pilih</option>
                                <?php foreach ($kategori as $dtKategori) : ?>
                                    <option value="<?= $dtKategori->id_kategori ?>"><?= $dtKategori->nama_kategori; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="form-group">
                                <label for="namaProduk">Nama Produk</label>
                                <input type="text" name="nama_produk" class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <label for="namaProduk">Stock Produk</label>
                                <input type="text" name="stock_produk" class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <label for="namaProduk">Harga Satuan</label>
                                <input type="text" name="harga_satuan" class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <label for="namaGambar">Foto</label>
                                <input type="file" name="gambar" class="form-control" id="">
                            </div>
                            <hr>
                            <div class="form-group">
                                <button type="submit" class="btn btn-primary btn-sm">Simpan Produk</button>
                            </div>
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