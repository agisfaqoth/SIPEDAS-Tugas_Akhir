<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Pengaduan</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="<?= base_url('adminlte/') ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <!-- Custom CSS for Styling -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .card {
            border-radius: 8px;
        }
        .alert {
            border-radius: 8px;
        }
        .container {
            max-width: 600px;
        }
        .form-group label {
            font-weight: bold;
        }
    </style>
</head>

                <!-- Menampilkan pesan error -->
                <?php if (session()->getFlashdata('errors')): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach (session()->getFlashdata('errors') as $error): ?>
                                <li><?= esc($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Menampilkan pesan sukses -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="alert alert-success">
                        <?= session()->getFlashdata('success') ?>
                    </div>
                <?php endif; ?>

                <!-- Form pengaduan -->
                <form action="<?= base_url('pengaduan/kirim') ?>" method="post">
                    <?= csrf_field() ?>

                    

    <!-- jQuery, Bootstrap JS -->
    <script src="<?= base_url('adminlte/') ?>bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url('adminlte/') ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
