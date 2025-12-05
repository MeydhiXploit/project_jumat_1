<!-- Begin Page Content -->
<div class="container-fluid">

    <!-- Page Heading -->
    <h1 class="h3 mb-0 text-gray-800">Form Ubah Produk</h1>
    <!-- DataTales Example -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <form method="post" enctype="multipart/form-data" action="<?= base_url('index.php/produk/simpanFrmUbahProduk') ?>">
                        <div class="form-group">
                            <label for="">Pilih Kategori</label>
                            <select class="form-control" name="id_kategori" id="">
                                <option value="<?= $produk->id_kategori ?>"><?= $produk->nama_kategori ?></option>
                                <?php foreach ($kategori as $dtKategori) : ?>
                                    <option value="<?= $dtKategori->id_kategori ?>"><?= $dtKategori->nama_kategori; ?></option>
                                <?php endforeach; ?>
                            </select>
                            <input type="hidden" name="id_produk" value="<?= $produk->id_produk; ?>">
                            <div class="form-group">
                                <label for="namaProduk">Nama Produk</label>
                                <input type="text" value="<?= $produk->nama_produk; ?>" name="nama_produk" class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <label for="namaProduk">Stock Produk</label>
                                <input type="text" value="<?= $produk->stock_produk; ?>" name="stock_produk" class="form-control" id="">
                            </div>
                            <div class="form-group">
                                <label for="namaProduk">Harga Satuan</label>
                                <input type="text" value="<?= $produk->harga_satuan; ?>" name="harga_satuan" class="form-control" id="">
                            </div>
                            <div class=" form-group">
                                <label for="gambarImage">Foto</label>
                                <input type="file" name="gambar" id="gambarImage" class="form-control" value="<?= $produk->foto; ?>">
                            </div>
                            <div class="col-md-4">
                                <img src="<?= base_url(); ?>dokumen/<?= $produk->foto; ?>" width="100" alt="">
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