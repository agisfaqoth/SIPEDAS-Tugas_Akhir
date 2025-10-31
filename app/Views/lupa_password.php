<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>Lupa Password | SIPEDAS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="<?= base_url('adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center">Lupa Password</h2>

            <!-- Menampilkan pesan sukses atau error -->
            <?php if (session()->getFlashdata('success')): ?>
                <div class="alert alert-success">
                    <?= session()->getFlashdata('success') ?>
                </div>
            <?php endif; ?>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('lupa-password/send-otp') ?>" method="post">
                <?= csrf_field() ?>
                
                <div class="form-group">
                    <label for="phone_number">Masukkan Nomor HP Anda</label>
                    <input type="text" class="form-control" id="phone_number" name="phone_number" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Kirim OTP</button>
                </div>
            </form>

            <div class="text-center mt-3">
                <p><a href="<?= base_url('login'); ?>">Kembali ke Login</a></p>
            </div>
        </div>
    </div>
</div>
</body>
</html>
