<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Transaksi / Detail Peminjaman</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Detail Peminjaman: <?= $peminjaman['no_peminjaman']; ?></div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-7">
                            <table class="table table-bordered">
                                <tr><th>No Peminjaman</th><td><?= $peminjaman['no_peminjaman']; ?></td></tr>
                                <tr><th>Nama Anggota</th><td><?= $peminjaman['id_anggota']; ?></td></tr>
                                <tr><th>Tgl Pinjam</th><td><?= $peminjaman['tgl_pinjam']; ?></td></tr>
                                <tr><th>Status</th><td><span class="label label-warning"><?= $peminjaman['status_transaksi']; ?></span></td></tr>
                            </table>
                            <a href="<?= base_url('admin/data-transaksi-peminjaman'); ?>" class="btn btn-primary">Kembali</a>
                        </div>
                        <div class="col-md-5 text-center">
                            <div class="panel panel-info">
                                <div class="panel-heading">QR Code Verifikasi</div>
                                <div class="panel-body">
                                    <?php if (!empty($peminjaman['qr_code'])): ?>
                                        <img src="<?= base_url('Assets/qr_code/' . $peminjaman['qr_code']); ?>" class="img-responsive" style="margin:0 auto; width:150px;">
                                    <?php else: ?>
                                        <p>QR Code belum tersedia</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>