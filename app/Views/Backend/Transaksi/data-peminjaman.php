<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Transaksi / Data Peminjaman</li>
        </ol>
    </div>

    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Transaksi Peminjaman Buku</div>
                <div class="panel-body">
                    <table data-toggle="table" data-search="true" data-pagination="true">
                        <thead>
                            <tr>
                                <th data-sortable="true">No Peminjaman</th>
                                <th data-sortable="true">Nama Anggota</th>
                                <th data-sortable="true">Tanggal Peminjaman</th>
                                <th data-sortable="true">Total Buku</th>
                                <th data-sortable="true">Status Transaksi</th>
                                <th data-sortable="true">Status Ambil</th>
                                <th>Opsi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach($peminjaman as $row): ?>
                            <tr>
                                <td><?= $row['no_peminjaman']; ?></td>
                                <td><?= $row['nama_anggota']; ?></td>
                                <td><?= $row['tgl_pinjam']; ?></td>
                                <td><?= $row['total_pinjam']; ?></td>
                                <td>
                                    <span class="label label-warning"><?= $row['status_transaksi']; ?></span>
                                </td>
                                <td><?= $row['status_ambil_buku']; ?></td>
                                <td>
                                    <a href="<?= base_url('admin/detail-peminjaman/'.$row['no_peminjaman']); ?>" class="btn btn-info btn-sm">
                                        <span class="glyphicon glyphicon-search"></span> Lihat Detail
                                    </a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>