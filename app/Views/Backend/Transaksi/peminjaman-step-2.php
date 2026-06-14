<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li>Transaksi</li>
            <li class="active">Peminjaman</li>
        </ol>
    </div><div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Data Anggota</h3>
                    <hr />
                    <div class="form-group col-md-6">
                        <label>ID Anggota</label>
                        <br /><?= session()->get('idAgt'); ?>
                    </div>
                    <div class="form-group col-md-6">
                        <label>Nama Anggota</label>
                        <br /><?= $dataAnggota['nama_anggota']; ?>
                    </div>
                    <div style="clear:both;"></div>

                    <br />
                    <h3>Keranjang Peminjaman Buku</h3>
                    <table data-toggle="table">
                        <thead>
                            <tr>
                                <th data-sortable="true">No</th>
                                <th data-sortable="true">Judul Buku</th>
                                <th data-sortable="true">Pengarang</th>
                                <th data-sortable="true">Penerbit</th>
                                <th data-sortable="true">Tahun</th>
                                <th data-sortable="true">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0; foreach($dataTemp as $data): ?>
                            <tr>
                                <td><?= $no = $no + 1; ?></td>
                                <td><?= $data['judul_buku']; ?></td>
                                <td><?= $data['pengarang']; ?></td>
                                <td><?= $data['penerbit']; ?></td>
                                <td><?= $data['tahun']; ?></td>
                                <td>
                                    <button type="button" class="btn btn-warning" onclick="doDelete('<?= sha1($data['id_buku']); ?>')">
                                        <span class="glyphicon glyphicon-trash"></span> Hapus
                                    </button>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>

                    <?php if($jumlahTemp > 0): ?>
                        <br />
                        <a href="<?= base_url('admin/simpan-transaksi-peminjaman'); ?>" class="btn btn-primary btn-block">Simpan Transaksi Peminjaman Buku</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div><div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <table data-toggle="table" data-pagination="true" data-search="true">
                        <thead>
                            <tr>
                                <th data-sortable="true">No</th>
                                <th data-sortable="true">Judul Buku</th>
                                <th data-sortable="true">Pengarang</th>
                                <th data-sortable="true">Penerbit</th>
                                <th data-sortable="true">Tahun</th>
                                <th data-sortable="true">Jumlah</th>
                                <th data-sortable="true">Kategori</th>
                                <th data-sortable="true">Cover</th>
                                <th data-sortable="true">E-Book</th>
                                <th data-sortable="true">Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $no = 0; foreach($dataBuku as $data): ?>
                            <tr>
                                <td><?= $no = $no + 1; ?></td>
                                <td><?= $data['judul_buku']; ?></td>
                                <td><?= $data['pengarang']; ?></td>
                                <td><?= $data['penerbit']; ?></td>
                                <td><?= $data['tahun']; ?></td>
                                <td><?= $data['jumlah_eksemplar']; ?></td>
                                <td><?= $data['nama_kategori']; ?></td>
                                <td><img src="<?= base_url('Assets/CoverBuku/'.$data['cover_buku']); ?>" width="80px"></td>
                                <td><a href="<?= base_url('Assets/E-book/'.$data['e_book']); ?>" target="_blank"><?= $data['e_book']; ?></a></td>
                                <td>
                                    <?php if($data['jumlah_eksemplar'] != "0"): ?>
                                        <a href="<?= base_url('admin/simpan-temp-pinjam')."/".sha1($data['id_buku']); ?>" class="btn btn-primary">Pinjam Buku</a>
                                    <?php else: ?>
                                        <button class="btn btn-default" disabled>Habis</button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div></div>

<script type="text/javascript">
function doDelete(idDelete) {
    swal({
        title: "Hapus Data Peminjaman?",
        text: "Data ini akan terhapus permanen!!",
        icon: "warning",
        buttons: true,
        dangerMode: true,
    })
    .then((ok) => {
        if (ok) {
            window.location.href = '<?= base_url('admin/hapus-temp/'); ?>' + idDelete;
        }
    });
}
</script>