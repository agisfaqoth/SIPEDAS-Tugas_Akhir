<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S I P E D A S | Print Data Alumni</title>
    <link rel="shortcut icon" href="<?php echo base_url('dist/img/logo.png'); ?>">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
        }

        table {
            border-collapse: collapse;
            width: 100%;
            margin-bottom: 20px;
        }

        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }

        th {
            background-color: #f2f2f2;
        }

        h2 {
            margin-top: 20px;
            text-align: center;
        }

        table {
            margin: 0 auto;
        }
    </style>
</head>
<body>
    <form method="GET" action="<?= base_url('print_alumni') ?>">
        <label for="tahun_angkatan">Pilih Tahun Angkatan:</label>
        <select name="tahun_angkatan" id="tahun_angkatan">
            <option value="">Semua</option>
            <?php foreach ($tahun_angkatan as $tahun) : ?>
                <option value="<?= $tahun ?>"><?= $tahun ?></option>
            <?php endforeach; ?>
        </select>

        <label for="alumni_id">Pilih Alumni:</label>
        <select name="alumni_id" id="alumni_id">
            <option value="">Semua</option>
            <?php foreach ($all_data_alumni as $alumni) : ?>
                <option value="<?= $alumni->id_alumni ?>"><?= $alumni->nama ?></option>
            <?php endforeach; ?>
        </select>

        <button type="submit">Filter</button>
    </form>

    <h2>DATA ALUMNI</h2>
    <table id="example2" class="table table-bordered table-hover" style="border: 1px solid #dee2e6;">
        <thead style="text-align: center;">
            <tr>
                <th style="border-bottom: none; text-align: center;">No</th>
                <th style="border-bottom: none; text-align: center;">Nama</th>
                <th style="border-bottom: none; text-align: center;">Tempat Lahir</th>
                <th style="border-bottom: none; text-align: center;">Tanggal Lahir</th>
                <th style="border-bottom: none; text-align: center;">Jenis Kelamin</th>
                <th style="border-bottom: none; text-align: center;">Tahun Angkatan</th>
                <th style="border-bottom: none; text-align: center;">Nama Ibu</th>
                <th style="border-bottom: none; text-align: center;">Nama Ayah</th>
                <th style="border-bottom: none; text-align: center;">Alamat</th>
                <th style="border-bottom: none; text-align: center;">No. Telepon</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($all_data_alumni)) : ?>
                <?php $i = 1; foreach ($all_data_alumni as $alumni) : ?>
                    <tr>
                        <td style="text-align: center;"><?= $i++ ?></td>
                        <td><?= $alumni->nama ?></td>
                        <td style="text-align: center;"><?= $alumni->tempat_lahir ?></td>
                        <td style="text-align: center;"><?= $alumni->tanggal_lahir ?></td>
                        <td style="text-align: center;"><?= $alumni->jk ?></td>
                        <td style="text-align: center;"><?= $alumni->angkatan ?></td>
                        <td><?= $alumni->nama_ibu ?></td>
                        <td><?= $alumni->nama_ayah ?></td>
                        <td><?= $alumni->alamat ?></td>
                        <td style="text-align: center;"><?= $alumni->no_tlpn ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="10" style="text-align: center;">Tidak ada data alumni yang ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>
