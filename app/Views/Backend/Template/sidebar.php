<div id="sidebar-collapse" class="col-sm-3 col-lg-2 sidebar">
    <ul class="nav menu">
        <li>
            <a href="<?= base_url('admin/dashboard-admin');?>">
                <span class="glyphicon glyphicon-dashboard"></span> Dashboard
            </a>
        </li>
        
        <li><a href="<?= base_url('admin/master-data-admin');?>"><span class="glyphicon glyphicon-user"></span> Data Admin</a></li>
        <li><a href="<?= base_url('admin/master-data-anggota');?>"><span class="glyphicon glyphicon-briefcase"></span> Data Anggota</a></li>
        <li><a href="<?= base_url('admin/master-data-kategori');?>"><span class="glyphicon glyphicon-tags"></span> Data Kategori</a></li>
        <li><a href="<?= base_url('admin/master-data-rak');?>"><span class="glyphicon glyphicon-inbox"></span> Data Rak</a></li>
        <li><a href="<?= base_url('admin/master-buku');?>"><span class="glyphicon glyphicon-book"></span> Data Buku</a></li>

        <li role="presentation" class="divider"></li>
        
        <li>
            <a href="<?= base_url('admin/peminjaman-step-1'); ?>">
                <span class="glyphicon glyphicon-transfer"></span> Transaksi Peminjaman
            </a>
        </li>
        <li>
            <a href="<?= base_url('admin/data-transaksi-peminjaman'); ?>">
                <span class="glyphicon glyphicon-file"></span> Detail Transaksi 
            </a>
        </li>
        <li><a href="<?= base_url('admin/pengembalian-buku'); ?>"><span class="glyphicon glyphicon-check"></span> Data Pengembalian</a></li>
        <li><a href="<?= base_url('admin/laporan'); ?>"><span class="glyphicon glyphicon-list-alt"></span> Laporan</a></li>
        
        <li role="presentation" class="divider"></li>
        
        <li>
            <a href="<?= base_url('admin/logout');?>"><span class="glyphicon glyphicon-log-out"></span> Logout</a>
        </li>
    </ul>
    
    <div class="attribution">Template by <a href="http://www.medialoot.com">Medialoot</a></div>
</div>