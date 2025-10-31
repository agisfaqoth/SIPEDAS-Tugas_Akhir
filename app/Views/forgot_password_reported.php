<!-- forgot_password_reported.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Laporan Lupa Password Berhasil</title>
    <style>
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 5px;
        }
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
    </style>
</head>
<body>
    <h2>Laporan Lupa Password Berhasil</h2>

    <!-- Menampilkan pesan notifikasi jika ada -->
    <?php if (session()->getFlashdata('success')): ?>
        <div class="alert alert-success">
            <?php echo session()->getFlashdata('success'); ?>
        </div>
    <?php elseif (session()->getFlashdata('error')): ?>
        <div class="alert alert-error">
            <?php echo session()->getFlashdata('error'); ?>
        </div>
    <?php endif; ?>

    <p>Terima kasih telah melaporkan masalah lupa password. Kami akan segera memproses permintaan Anda dan menghubungi Anda melalui nomor telepon yang terdaftar.</p>
</body>
</html>
