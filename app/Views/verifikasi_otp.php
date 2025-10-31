<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Verifikasi OTP</title>
    <link rel="stylesheet" href="<?= base_url('adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css') ?>">
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <h2 class="text-center">Verifikasi OTP</h2>

            <?php if (session()->getFlashdata('error')): ?>
                <div class="alert alert-danger">
                    <?= session()->getFlashdata('error') ?>
                </div>
            <?php endif; ?>

            <form action="<?= base_url('verifikasi-otp/proses') ?>" method="post">
                <?= csrf_field() ?>
                <div class="form-group">
                    <label for="phone_number">Nomor HP</label>
                    <input type="text" class="form-control" name="phone_number" required>
                </div>

                <div class="form-group">
                    <label for="otp_code">Kode OTP</label>
                    <input type="text" class="form-control" name="otp_code" required>
                </div>

                <div class="form-group">
                    <button type="submit" class="btn btn-primary btn-block">Verifikasi</button>
                </div>
            </form>
        </div>
    </div>
</div>
</body>
</html>
