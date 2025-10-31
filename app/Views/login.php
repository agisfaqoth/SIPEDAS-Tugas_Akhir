<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>S I P E D A S | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>dist/css/AdminLTE.min.css">
    <link rel="shortcut icon" href="<?php echo base_url('dist/img/logo.png'); ?>">
    
    <style>
        body {
            background-image: url('<?= base_url('dist/img/login.jpg'); ?>');
            background-size: cover;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            width: 400px;
            background-color: rgba(255, 255, 255, 0.95);
            padding: 20px;
            border-radius: 10px;
            text-align: center;
            box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.2);
        }
        .btn-forgot {
            text-decoration: none;
            color: #007bff;
            display: block;
            margin-top: 10px;
        }
        .modal-content {
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

<div class="login-box">
    <h3><b>S I P E D A S</b></h3>
    <p>Sistem Informasi Pengolahan Data Santri</p>

    <!-- Pesan Error -->
    <?php if(session()->getFlashdata('gagal')):?>
        <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert">&times;</button>
            <?= session()->getFlashdata('gagal')?>
        </div>
    <?php endif;?>

    <!-- Form Login -->
    <form action="<?= base_url('processLogin')?>" method="post">
        <?= csrf_field()?>

        <div class="form-group">
            <input type="text" class="form-control" placeholder="Username" id="username" name="username" required autofocus>
        </div>

        <div class="form-group">
            <input type="password" class="form-control" placeholder="Password" id="password" name="password" required>
        </div>

        <button type="submit" class="btn btn-primary btn-block">LOGIN</button>
    </form>
        <br>
    <p>Belum punya akun? <a href="<?= base_url('registerSantri'); ?>">Daftar disini</a> atau <a href="#" data-toggle="modal" data-target="#forgotPasswordModal">lupa password</a>.</p>
    </br>
</div>

<!-- Modal Lupa Password -->
<div class="modal fade" id="forgotPasswordModal" tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <h4 class="text-center">Lupa Password</h4>
            <form action="<?= base_url('sendOtp') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label>Masukkan Nomor HP:</label>
                    <input type="text" class="form-control" name="phone_number" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">Kirim OTP</button>
            </form>
            <br>
            <p class="text-center mt-2">
                Tidak bisa menerima OTP? <a href="#" data-toggle="modal" data-target="#reportIssueModal">Laporkan masalah</a>
            </p>
    </br>
        </div>
    </div>
</div>

<!-- Modal Pengaduan Lupa Password -->
<div class="modal fade" id="reportIssueModal" tabindex="-1" role="dialog" aria-labelledby="reportIssueModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title w-100 text-center" id="reportIssueModalLabel">Form Pengaduan Lupa Password</h5>
               
            </div>
            <div class="modal-body">
                <!-- Form pengaduan -->
                <form action="<?= base_url('view_pengaduan') ?>" method="post">
                    <?= csrf_field() ?>

                    <div class="form-group">
                        <label for="nama">Nama:</label>
                        <input type="text" class="form-control" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="no_tlpn">Nomor Telepon:</label>
                        <input type="text" class="form-control" id="no_tlpn" name="no_tlpn" placeholder="Masukkan nomor telepon Anda" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Pesan Pengaduan:</label>
                        <textarea class="form-control" id="pesan" name="pesan" rows="4" placeholder="Tuliskan pengaduan Anda" required></textarea>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-danger btn-block">Kirim Pengaduan</button>
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
            </div>
                </form>
        </div>
    </div>
</div>

<!-- Bootstrap JS dan jQuery -->
<script src="<?= base_url('adminlte/') ?>bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url('adminlte/') ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>

<!-- Custom CSS untuk menambah gaya -->
<style>
    .modal-content {
        border-radius: 8px;
    }
    .modal-header {
        background-color: #f1f1f1;
        border-bottom: 1px solid #ddd;
    }
    .modal-footer {
        background-color: #f1f1f1;
        border-top: 1px solid #ddd;
    }
    .modal-title {
        font-size: 2rem;
        font-weight: bold;
    }
    .form-group label {
        font-weight: bold;
    }
    .form-control {
        border-radius: 5px;
        padding: 10px;
    }
    .btn {
        border-radius: 5px;
    }
    .btn-danger {
        background-color: #e74c3c;
        border: none;
    }
    .btn-danger:hover {
        background-color: #c0392b;
    }
    .close {
        font-size: 1.5rem;
        color: #000;
    }
</style>


<script src="<?= base_url('adminlte/');?>bower_components/jquery/dist/jquery.min.js"></script>
<script src="<?= base_url('adminlte/');?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
