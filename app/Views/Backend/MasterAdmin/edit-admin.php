<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">
    <div class="row">
        <ol class="breadcrumb">
            <li><a href="#"><span class="glyphicon glyphicon-home"></span></a></li>
            <li class="active">Edit Data Admin</li>
        </ol>
    </div>
    
    <div class="row">
        <div class="col-lg-12">
            <div class="panel panel-default">
                <div class="panel-heading">Edit Data Admin</div>
                <div class="panel-body">
                    <form action="<?= base_url('admin/update-admin'); ?>" method="post">
                        <input type="hidden" name="id_admin" value="<?= $admin['id_admin']; ?>">
                        
                        <div class="form-group col-md-6">
                            <label>Nama Admin</label>
                            <input type="text" class="form-control" name="nama_admin" value="<?= $admin['nama_admin']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <label>Username Admin</label>
                            <input type="text" class="form-control" name="username_admin" value="<?= $admin['username_admin']; ?>" required="required">
                        </div>
                        <div style="clear:both;"></div>
                        
                        <div class="form-group col-md-6">
                            <label>Akses Level</label>
                            <select class="form-control" name="akses_level" required="required">
                                <option value="">-- Pilih Level --</option>
                                <option value="2" <?= ($admin['akses_level'] == 2) ? 'selected' : ''; ?>>Kepala Perpustakaan</option>
                                <option value="3" <?= ($admin['akses_level'] == 3) ? 'selected' : ''; ?>>Admin Perpustakaan</option>
                            </select>
                        </div>
                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="<?= base_url('admin/master-data-admin'); ?>" class="btn btn-danger">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>