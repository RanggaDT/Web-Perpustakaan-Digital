<div class="col-sm-9 col-sm-offset-3 col-lg-10 col-lg-offset-2 main">

    <div class="row">
        <ol class="breadcrumb">
            <li>
                <a href="#">
                    <span class="glyphicon glyphicon-home"></span>
                </a>
            </li>
            <li>Master Data Rak</li>
            <li class="active">Edit Data Rak</li>
        </ol>
    </div><div class="row">
        <div class="col-md-12">
            <div class="panel panel-default">
                <div class="panel-body">
                    <h3>Edit Data Rak</h3>
                    <hr />

                    <form action="<?= base_url('admin/update-data-rak');?>" method="post">
                        
                        <input type="hidden" name="id_rak" value="<?= $data_rak['id_rak']; ?>">

                        <div class="form-group col-md-6">
                            <label>Nama Rak</label>
                            <input type="text"
                                   class="form-control"
                                   name="nama_rak"
                                   value="<?= $data_rak['nama_rak']; ?>"
                                   placeholder="Masukkan Nama Rak"
                                   required="required">
                        </div>

                        <div style="clear:both;"></div>

                        <div class="form-group col-md-6">
                            <button type="submit" class="btn btn-primary">
                                Simpan Perubahan
                            </button>

                            <a href="<?= base_url('admin/master-data-rak');?>" class="btn btn-danger">
                                Batal
                            </a>
                        </div>

                        <div style="clear:both;"></div>

                    </form>
                </div>
            </div>
        </div>
    </div></div>```