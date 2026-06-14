<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Master Data Buku</li>
            <li class="active">Edit Data Buku</li>
        </ol>
    </div><div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Edit Buku</h3>
                    <hr />

                    <form action="<?= base_url('admin/update-buku'); ?>" method="post" enctype="multipart/form-data">
                        
                        <input type="hidden" name="id_buku" value="<?= $data_buku['id_buku']; ?>">

                        <div class="form-group col-md-6">
                            <label>Judul Buku</label>
                            <input type="text" class="form-control" name="judul_buku" value="<?= $data_buku['judul_buku']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Pengarang</label>
                            <input type="text" class="form-control" name="pengarang" value="<?= $data_buku['pengarang']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Penerbit</label>
                            <input type="text" class="form-control" name="penerbit" value="<?= $data_buku['penerbit']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Tahun</label>
                            <input type="text" class="form-control" name="tahun" value="<?= $data_buku['tahun']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Jumlah Eksemplar</label>
                            <input type="number" class="form-control" name="jumlah_eksemplar" value="<?= $data_buku['jumlah_eksemplar']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Kategori Buku</label>
                            <select class="form-control" name="id_kategori" required="required">
                                <?php foreach($kategori as $kat): ?>
                                    <option value="<?= $kat['id_kategori']; ?>" <?= ($data_buku['id_kategori'] == $kat['id_kategori']) ? 'selected' : ''; ?>>
                                        <?= $kat['nama_kategori']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Keterangan</label>
                            <input type="text" class="form-control" name="keterangan" value="<?= $data_buku['keterangan']; ?>">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Rak</label>
                            <select class="form-control" name="id_rak" required="required">
                                <?php foreach($rak as $r): ?>
                                    <option value="<?= $r['id_rak']; ?>" <?= ($data_buku['id_rak'] == $r['id_rak']) ? 'selected' : ''; ?>>
                                        <?= $r['nama_rak']; ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Cover Buku</label>
                            <br>
                            <?php if(!empty($data_buku['cover_buku'])): ?>
                                <img src="<?= base_url('Assets/CoverBuku/'.$data_buku['cover_buku']); ?>" width="100px" style="margin-bottom:10px; border:1px solid #ccc;">
                                <p><small>File saat ini: <?= $data_buku['cover_buku']; ?></small></p>
                            <?php endif; ?>
                            <input type="file" class="form-control" name="cover_buku">
                            <small><i>Kosongkan jika tidak ingin ganti cover</i></small>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
    <label>E-Book</label>
    <br>
    <?php if(!empty($data_buku['e_book'])): ?>
        <div style="margin-bottom:10px;">
            <embed src="<?= base_url('Assets/E-Book/'.$data_buku['e_book']); ?>" 
                   type="application/pdf" 
                   width="100%" 
                   height="300px" />
            
            <p style="margin-top:5px;">
                <small>File saat ini: <b><?= $data_buku['e_book']; ?></b></small>
            </p>
            
            <a href="<?= base_url('Assets/E-Book/'.$data_buku['e_book']); ?>" target="_blank" class="btn btn-xs btn-primary">
                <i class="glyphicon glyphicon-new-window"></i> Buka Fullscreen
            </a>
        </div>
    <?php else: ?>
        <p><i>Belum ada file E-Book</i></p>
    <?php endif; ?>
    
    <input type="file" class="form-control" name="e_book" style="margin-top:10px;">
    <small><i>Format: PDF. Kosongkan jika tidak ingin ganti.</i></small>
</div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?= base_url('admin/master-buku'); ?>" class="btn btn-danger">Batal</a>
                        </div>
                        <div style="clear:both;"></div>

                    </form>
                </div>
            </div>
        </div>
    </div></div>```

Kode ini sudah mencakup semua permintaan Anda: struktur *sidebar* tetap, logika untuk *Edit* (bukan *Input*), dan tampilan *preview* file yang informatif. Pastikan controller `update-buku` Anda sudah menangani *upload* file baru dan menangani kondisi jika user tidak mengunggah file baru (menggunakan file lama). 

Apakah ada bagian lain yang perlu saya bantu sesuaikan?