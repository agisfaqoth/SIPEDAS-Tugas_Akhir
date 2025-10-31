<?php
$selectedYear = isset($_GET['tahun']) ? $_GET['tahun'] : '';
?>
<?php if (session()->has('success')): ?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success') ?>
    </div>
<?php endif; ?>

<?php if (session()->has('error')): ?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error') ?>
    </div>
<?php endif; ?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <title>S I P E D A S | Data Santri</title>
    <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
    <link rel="stylesheet" href="<?= base_url('adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/AdminLTE.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/plugins/jvectormap/jquery-jvectormap-1.2.2.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
    <link rel="stylesheet" href="<?= base_url('adminlte/dist/css/skins/_all-skins.min.css'); ?>">
    <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="<?= base_url('plugins/fontawesome-free/css/all.min.css'); ?>">
    <link rel="shortcut icon" href="<?= base_url('dist/img/logo.png'); ?>">

    <style>
        /* Custom styles */
        .dashboard {
            display: flex;
            flex-direction: column;
            align-items: center;
            text-align: center;
            margin-bottom: 20px;
        }

        .judul {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 10px;
            color: #333;
        }

        .button-container {
            display: flex;
            justify-content: space-around;
            width: 100%;
            max-width: 600px;
            margin-top: 19px;
        }

        .button {
            padding: 12px;
            text-align: center;
            text-decoration: none;
            display: inline-block;
            font-size: 16px;
            cursor: pointer;
            border: none;
            border-radius: 8px;
            width: 150px;
            transition: background-color 0.3s;
            color: #fff;
        }

        .button-datasantri {
            background-color: #4CAF50;
        }

        .button-dataalumni {
            background-color: #F44336;
        }

        .button-laporan {
            background-color: #3498db;
        }

        .small-box {
            text-align: center;
            border-radius: 8px;
            padding: 20px;
            margin: 10px;
            transition: transform 0.3s;
        }

        .small-box:hover {
            transform: scale(1.05);
        }

        .small-box .icon {
            font-size: 60px;
        }

        .stats-container {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            max-width: 800px;
            margin: 20px auto;
        }

        .dataTables_wrapper {
            width: 100%;
            overflow-x: auto;
        }

        table.dataTable thead th,
        table.dataTable tbody td {
            white-space: nowrap;
        }

        .main-footer {
            background-color: #f9f9f9;
            border-top: 1px solid #d2d6de;
            color: #444;
            padding: 10px 20px;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
    </style>
</head>

<body class="hold-transition skin-blue sidebar-mini">
    <div class="wrapper">

        <!-- Header -->
        <header class="main-header">
            <a href="#" class="logo">
                <span class="logo-mini">
                    <img src="<?= base_url('dist/img/logo.png') ?>" class="img-circle" alt="User Image" style="width: 47px; height: auto; margin: 0 auto;">
                </span>
                <span class="logo-lg">
                    <img src="<?= base_url('dist/img/logo.png') ?>" class="img-circle" style="width: 40px; height: auto; margin-right: 10px;">
                    <b>S I P E D A S</b>
                </span>
            </a>
            <nav class="navbar navbar-static-top">
                <a href="#" class="sidebar-toggle" data-toggle="push-menu" role="button">
                    <span class="sr-only">Toggle navigation</span>
                </a>
                <div class="navbar-custom-menu">
                    <ul class="nav navbar-nav">
                        <li class="dropdown user user-menu">
                            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                                <span class="hidden-xs">Hi, <?= session()->get('nama'); ?></span>
                            </a>
                        </li>
                        <li>
                            <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
                        </li>
                    </ul>
                </div>
            </nav>
        </header>

        <aside class="main-sidebar">
            <section class="sidebar">
                <ul class="sidebar-menu" data-widget="tree">
                    <li class="header">MASTER DATA</li>
                    <li>
                        <a href="<?= base_url('dashboard'); ?>">
                            <i class="nav-icon fas fa-tachometer-alt text-primary"></i> <span>Dashboard</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= base_url('view_santri'); ?>">
                            <i class="nav-icon fas fa-envelope text-warning"></i> <span>Data Santri</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= base_url('view_alumni'); ?>">
                            <i class="nav-icon fas fa-envelope text-danger"></i> <span>Data Alumni</span>
                        </a>
                    </li>

                    <li class="header">LAPORAN</li>
                    <li>
                        <a href="<?= base_url('view_laporan_santri'); ?>">
                            <i class="fas fa-inbox"></i> <span>Laporan Data Santri</span>
                        </a>
                    </li>

                    <li>
                        <a href="<?= base_url('view_laporan_alumni'); ?>">
                            <i class="fas fa-file-export"></i> <span>Laporan Data Alumni</span>
                        </a>
                    </li>

                    <li class="header">PENGADUAN</li>
                    <li>
                        <a href="<?= base_url('view_laporan_pengaduan'); ?>">
                            <i class="fas fa-users"></i> <span>Laporan Pengaduan</span>
                        </a>
                    </li>

                    <li class="header">SEKOLAH</li>
                    <li>
                        <a href="<?= base_url('view_sekolah'); ?>">
                            <i class="fa fa-building"></i> <span>Data Sekolah</span>
                        </a>
                    </li>

                    <li class="header">MANAJEMEN PENGGUNA</li>
                    <li>
                        <a href="<?= base_url('view_user'); ?>">
                            <i class="fas fa-users"></i> <span>Pengguna</span>
                        </a>
                    </li>

                    <li class="header">LOGOUT</li>
                    <li>
                        <a href="<?= base_url('logout'); ?>">
                            <i class="fas fa-sign-out-alt text-danger"></i> <span>Log Out</span>
                        </a>
                    </li>
                </ul>
            </section>
        </aside>

        <div class="content-wrapper">
      <section class="content-header">
        <h1 style="font-size: 2.5em; text-align: center;"><b>DATA SANTRI</b></h1>
        <ol class="breadcrumb">
          <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-home"></i> Home</a></li>
          <li class="active">Data Santri</li>
        </ol>
      </section>

      <section class="content">
  <div class="container-fluid">
    <div class="row">
      <div class="col-md-19 ">
        <div class="box box-default">
          <div class="box-body">
            <div class="d-flex justify-content-end" style="text-align: right;">
                    <a href="<?= base_url('add_santri') ?>" class="btn btn-primary">+ Tambah Data Santri</a>
                  </div>
                  <br>
                  <div class="table-responsive">
              <table id="dataTable" class="table table-bordered table-hover" style="border: 1px solid #dee2e6;">
                <thead style="text-align: center;">
                <tr>
                <th style="border-bottom: none; text-align: center;">No</th>
                <th style="border-bottom: none; text-align: center;">Nama</th>
                <th style="border-bottom: none; text-align: center;">Jenis Kelamin</th>
                <th style="border-bottom: none; text-align: center;">Tanggal Masuk</th>
                <th style="border-bottom: none; text-align: center;">Alamat</th>
                <th style="border-bottom: none; text-align: center;">No. Telepon</th>
                <th style="border-bottom: none; text-align: center;">Aksi</th>
              </tr>
        </thead>
        <tbody>
              <?php $i=1; foreach ($all_data_santri as $santri) : ?>
              <tr>
                <td style="text-align: center;"><?= $i++ ?></td>
                <td><?= $santri->nama ?></td>
                <td style="text-align: center;"><?= $santri->jk ?></td>
                <td style="text-align: center;"><?= $santri->tanggal_masuk ?></td>
                <td><?= $santri->alamat ?></td>
                <td style="text-align: center;"><?= $santri->no_tlpn ?></td>
                <td style="text-align: center;">
                <a href="<?= base_url('edit_santri') . '/' . $santri->id_santri ?>" class="btn btn-warning" title="Edit"><i class="fa fa-edit"></i></a>
                <a href="<?= base_url('delete_santri') . '/' . $santri->id_santri ?>" class="btn btn-danger" title="Hapus" onclick="return confirm('Apakah Anda yakin ingin menghapus data santri ini?');"><i class="fa fa-trash"></i></a>
                <a href="#" class="btn btn-success" title="Transfer" data-toggle="modal" data-target="#angkatanModal" onclick="setSantriId(<?= $santri->id_santri ?>)">Transfer to Alumni</a>
</td>

              </tr>
              <?php endforeach ?>
                      </tbody>
                    </table>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </section>
    </div>

                <!-- Modal untuk Memilih Tahun Angkatan -->
                <div class="modal fade" id="angkatanModal" tabindex="-1" role="dialog" aria-labelledby="angkatanModalLabel" aria-hidden="true">
                    <div class="modal-dialog" role="document">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title" id="angkatanModalLabel">Pilih Tahun Angkatan</h5>
                                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form id="transferForm" method="post" action="<?= base_url('transfer_to_alumni'); ?>">
                                <div class="modal-body">
                                    <input type="hidden" name="id_santri" id="id_santri">
                                    <div class="form-group">
                                        <label for="angkatan">Tahun Angkatan</label>
                                        <select class="form-control" name="angkatan" id="angkatan" required>
                                            <option value="">Pilih Tahun Angkatan</option>
                                            <?php for ($i = 1990; $i <= 2090; $i++): ?>
                                                <option value="<?= $i ?>"><?= $i ?></option>
                                            <?php endfor; ?>
                                        </select>
                                    </div>
                                </div>
                                <div class="modal-footer">
                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                    <button type="submit" class="btn btn-primary">Pindah ke Alumni</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <script>
                    function setSantriId(id) {
                        document.getElementById('id_santri').value = id;
                    }
                </script>

            </section>
        </div>

        <footer class="main-footer">
            <div class="pull-right hidden-xs">
                <b>Version</b> 1.0
            </div>
            <strong>Copyright &copy; 2024 <a href="#">A G I S, A. M d. K o m</a>.</strong> All rights reserved.
        </footer>
    </div>

    <script src="<?= base_url('adminlte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
    <script src="<?= base_url('adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
    <script src="<?= base_url('adminlte/bower_components/fastclick/lib/fastclick.js'); ?>"></script>
    <script src="<?= base_url('adminlte/dist/js/adminlte.min.js'); ?>"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#dataTable').DataTable({
                "language": {
                    "lengthMenu": "Tampilkan _MENU_ data",
                    "zeroRecords": "Tidak ada data yang ditemukan",
                    "info": "Menampilkan halaman _PAGE_ dari _PAGES_",
                    "infoEmpty": "Tidak ada data yang tersedia",
                    "infoFiltered": "(disaring dari _MAX_ total data)",
                    "search": "Cari:",
                    "paginate": {
                        "first": "Pertama",
                        "last": "Terakhir",
                        "next": "Selanjutnya",
                        "previous": "Sebelumnya"
                    }
                }
            });
        });
    </script>
</body>

</html>
