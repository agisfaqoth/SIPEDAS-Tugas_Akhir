<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>S I P E D A S | Print Data Santri</title>
    <link rel="shortcut icon" href="<?= base_url('dist/img/logo.png'); ?>">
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
    <form method="GET" action="<?= base_url('print_santri') ?>">
        <label for="tahun_angkatan">Pilih Tahun Angkatan:</label>
        <select name="tahun_angkatan" id="tahun_angkatan">
            <option value="">Semua</option>
            <?php for ($tahun = 1990; $tahun <= 2090; $tahun++) : ?>
                <option value="<?= $tahun ?>"><?= $tahun ?></option>
            <?php endfor; ?>
        </select>

        <label for="santri_id">Pilih Santri:</label>
        <select name="santri_id" id="santri_id">
            <option value="">Semua</option>
            <?php foreach ($all_data_santri as $santri) : ?>
                <option value="<?= $santri->id_santri ?>"><?= $santri->nama ?></option> <!-- Ganti user_id dengan id_santri -->
            <?php endforeach; ?>
        </select>

        <button type="submit">Filter</button>
    </form>

    <h2>DATA SANTRI</h2>
    <table id="example2" class="table table-bordered table-hover" style="border: 1px solid #dee2e6;">
        <thead style="text-align: center;">
            <tr>
                <th style="border-bottom: none; text-align: center;">No</th>
                <th style="border-bottom: none; text-align: center;">Nama</th>
                <th style="border-bottom: none; text-align: center;">Tempat Lahir</th>
                <th style="border-bottom: none; text-align: center;">Tanggal Lahir</th>
                <th style="border-bottom: none; text-align: center;">Jenis Kelamin</th>
                <th style="border-bottom: none; text-align: center;">Tanggal Masuk</th>
                <th style="border-bottom: none; text-align: center;">Sekolah</th>
                <th style="border-bottom: none; text-align: center;">Nama Ibu</th>
                <th style="border-bottom: none; text-align: center;">Nama Ayah</th>
                <th style="border-bottom: none; text-align: center;">Alamat</th>
                <th style="border-bottom: none; text-align: center;">No. Telepon</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($all_data_santri)) : ?>
                <?php $i = 1; foreach ($all_data_santri as $santri) : ?>
                    <tr>
                        <td style="text-align: center;"><?= $i++ ?></td>
                        <td><?= $santri->nama ?></td>
                        <td><?= $santri->tempat_lahir ?></td>
                        <td style="text-align: center;"><?= $santri->tanggal_lahir ?></td>
                        <td style="text-align: center;"><?= $santri->jk ?></td>
                        <td style="text-align: center;"><?= $santri->tanggal_masuk ?></td>
                        <td style="text-align: center;"><?= $santri->nama_sekolah ?></td>
                        <td><?= $santri->nama_ibu ?></td>
                        <td><?= $santri->nama_ayah ?></td>
                        <td><?= $santri->alamat ?></td>
                        <td style="text-align: center;"><?= $santri->no_tlpn ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="11" style="text-align: center;">Tidak ada data santri yang ditemukan.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <script type="text/javascript">
        window.print();
    </script>
</body>
</html>
