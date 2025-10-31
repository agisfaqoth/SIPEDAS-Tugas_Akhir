<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>OTP Terkirim | S I P E D A S</title>
    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>bower_components/bootstrap/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>bower_components/font-awesome/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= base_url('adminlte/'); ?>dist/css/AdminLTE.min.css">
    <style>
        body, html {
            height: 100%;
            margin: 0;
            font-family: 'Arial', sans-serif;
            background-color: #f7f7f7;
        }
        .container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }
        .card {
            width: 100%;
            max-width: 500px;
            border-radius: 15px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff;
            color: #fff;
            border-top-left-radius: 15px;
            border-top-right-radius: 15px;
            padding: 20px;
            font-size: 24px;
            text-transform: uppercase;
        }
        .card-body {
            background-color: #fff;
            padding: 30px;
            text-align: center;
            border-bottom-left-radius: 15px;
            border-bottom-right-radius: 15px;
        }
        .btn-primary {
            background-color: #007bff;
            border-color: #007bff;
            padding: 10px 30px;
            font-size: 16px;
            border-radius: 25px;
            transition: background-color 0.3s ease;
        }
        .btn-primary:hover {
            background-color: #0056b3;
            border-color: #004085;
        }
        .lead {
            font-size: 18px;
            color: #333;
            margin-bottom: 20px;
        }
        .card-footer {
            font-size: 14px;
            color: #777;
            margin-top: 10px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="card">
            <div class="card-header text-center">
                OTP Terkirim
            </div>
            <div class="card-body">
                <p class="lead">Kode OTP telah berhasil dikirim ke nomor telepon Anda. Silakan cek pesan masuk Anda.</p>
                <p>Jika Anda tidak menerima OTP, pastikan nomor telepon Anda benar atau coba kirim ulang OTP.</p>
                <a href="<?= base_url('login'); ?>" class="btn btn-primary">Kembali ke Halaman Login</a>
            </div>
        </div>
    </div>

    <script src="<?= base_url('adminlte/'); ?>bower_components/jquery/dist/jquery.min.js"></script>
    <script src="<?= base_url('adminlte/'); ?>bower_components/bootstrap/dist/js/bootstrap.min.js"></script>
</body>
</html>
