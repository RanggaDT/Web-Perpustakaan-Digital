<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Aplikasi Perpustakaan</title>

    <link href="/Assets/css/bootstrap.min.css" rel="stylesheet">
    <link href="/Assets/css/datepicker3.css" rel="stylesheet">
    <link href="/Assets/css/styles.css" rel="stylesheet">
    <link href="/Assets/css/sweetalert2.min.css" rel="stylesheet">


    <style>
        /* BAGIAN UPDATE UNTUK BACKGROUND GAMBAR */
        body {
            /* 1. Ganti warna dengan gambar. Pastikan path gambar benar */
            background-image: url('https://images.unsplash.com/photo-1507842217343-583bb7270b66?q=80&w=2000'); 
            
            /* 2. Agar gambar memenuhi seluruh layar */
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            background-attachment: fixed; /* Gambar tidak ikut scroll */
            
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0;
            position: relative; /* Diperlukan untuk overlay */
        }

        /* 3. Menambahkan Lapisan Overlay Gelap agar Form Jelas */
        body::before {
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5); /* Hitam transparan 50% */
            z-index: 1; /* Di belakang form */
        }

        /* Memastikan container form berada di depan overlay */
        .container {
            position: relative;
            z-index: 2;
        }

        /* CSS Lainnya tetap sama, sedikit penyesuaian warna text bawah */
        .login-panel {
            border: none;
            box-shadow: 0 15px 35px rgba(0,0,0,0.3); /* Bayangan lebih kuat */
            border-radius: 12px;
            overflow: hidden;
            background-color: rgba(255, 255, 255, 0.95); /* Sedikit transparan agar menyatu */
        }
        .panel-heading {
            background-color: #30a5ff !important;
            color: white !important;
            font-weight: bold;
            text-align: center;
            font-size: 20px;
            padding: 20px !important;
            border: none;
        }
        .panel-body {
            padding: 30px !important;
        }
        .form-control {
            height: 45px;
            border-radius: 8px;
            box-shadow: none;
            border: 1px solid #ddd;
        }
        .form-control:focus {
            border-color: #30a5ff;
            box-shadow: 0 0 8px rgba(48, 165, 255, 0.2);
        }
        .btn-primary {
            height: 45px;
            border-radius: 8px;
            font-weight: bold;
            font-size: 16px;
            background-color: #30a5ff;
            border: none;
            transition: all 0.3s ease;
            width: 100%; 
            display: block;
            line-height: 30px;
        }
        .btn-primary:hover {
            background-color: #1b8adb;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(48, 165, 255, 0.3);
        }
        .checkbox label {
            color: #555;
        }
    </style>
</head>

<body>
    
    <div class="container">
        <div class="row">
            <div class="col-xs-10 col-xs-offset-1 col-sm-8 col-sm-offset-2 col-md-4 col-md-offset-4">
                <div class="login-panel panel panel-default">
                    <div class="panel-heading">
                        <span class="glyphicon glyphicon-book"></span> PERPUSTAKAAN
                    </div>
                    <div class="panel-body">
                        <form role="form" action="<?= base_url('admin/autentikasi-login');?>" method="post">
                            <fieldset>
                                <div class="form-group">
                                    <label>Username</label>
                                    <input class="form-control" placeholder="Masukkan Nama" name="username" type="text" autofocus required>
                                </div>
                                <div class="form-group">
                                    <label>Password</label>
                                    <input class="form-control" placeholder="Password" name="password" type="password" required>
                                </div>
                                <br>
                                <button type="submit" class="btn btn-primary btn-block">Login</button>
                            </fieldset>
                        </form>
                    </div>
                </div>
                <p class="text-center" style="margin-top: 20px; color: #eee; font-weight: bold; text-shadow: 1px 1px 2px rgba(0,0,0,0.5);">
                    &copy; 2026 Aplikasi Perpustakaan Digital
                </p>
            </div>
        </div>
    </div>
    
    <script src="/Assets/js/jquery-1.11.1.min.js"></script>
    <script src="/Assets/js/bootstrap.min.js"></script>
    <script src="/Assets/js/sweetalert2.min.js"></script>
    
    <?php if (session()->getFlashdata('success')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Success!", "<?php echo $_SESSION['success'] ?>", "success");
    });
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('error')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Sorry!", "<?php echo $_SESSION['error'] ?>", "error");
    });
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('warning')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Warning!", "<?php echo $_SESSION['warning'] ?>", "warning");
    });
</script>
<?php endif; ?>

<?php if (session()->getFlashdata('info')) : ?>
<script type="text/javascript">
    $(document).ready(function() {
        swal("Info!", "<?php echo $_SESSION['info'] ?>", "info");
    });
</script>
<?php endif; ?>
</body>
</html>