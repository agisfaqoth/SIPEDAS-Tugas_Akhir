<?php
$selectedYear = isset($_GET['tahun']) ? $_GET['tahun'] : '';
?>
<?php if (session()->has('success')):?>
    <div class="alert alert-success">
        <?= session()->getFlashdata('success')?>
    </div>
<?php endif;?>

<?php if (session()->has('error')):?>
    <div class="alert alert-danger">
        <?= session()->getFlashdata('error')?>
    </div>
<?php endif;?>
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
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.2/css/all.min.css" integrity="sha384-GLhlTQ8iYOVW4fiq48ImIep9QZ9q1t0Ua6P9GOA7R9UqjXt47Bybp2h2hUpJp1" crossorigin="anonymous">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic" rel="stylesheet">
  <link rel="stylesheet" href="<?php echo base_url('plugins/fontawesome-free/css/all.min.css'); ?>">
  <link rel="shortcut icon" href="<?php echo base_url('dist/img/logo.png'); ?>">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">

  <style>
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

    /* Tambahan CSS untuk DataTables */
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
        <h1 style="font-size: 2.5em; text-align: center;"><b>LAPORAN DATA SANTRI</b></h1>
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
            <a href="<?php echo base_url('print_santri');?>" class="btn btn-primary">
                <i class="fa fa-print"></i> Print Data Santri
              </a>
                  </div>
                  <br>
                  <div class="table-responsive">
              <table id="example2" class="table table-bordered table-hover" style="border: 1px solid #dee2e6;">
                <thead style="text-align: center;">
                <tr>
                        <th style="border-bottom: none; text-align: center;">No </th>
                        <th style="border-bottom: none; text-align: center;">Nama </th>
                          <th style="border-bottom: none; text-align: center;">Tempat lahir</th>
                          <th style="border-bottom: none; text-align: center;">Tanggal Lahir</th> <!-- Ganti Instansi ID menjadi Instansi -->
                          <th style="border-bottom: none; text-align: center;">Jenis Kelamin</th>
                          <th style="border-bottom: none; text-align: center;">Tanggal Masuk</th>
                          <th style="border-bottom: none; text-align: center;">Sekolah</th>
                          <th style="border-bottom: none; text-align: center;">Nama Ibu</th>
                          <th style="border-bottom: none; text-align: center;">Nama Ayah</th>
                          <th style="border-bottom: none; text-align: center;">Alamat</th>
                          <th style="border-bottom: none; text-align: center;">No. Telepon</th>
                          <th style="border-bottom: none; text-align: center;">Kartu Keluarga</th>
                          <th style="border-bottom: none; text-align: center;">KTP Ibu</th>
                          <th style="border-bottom: none; text-align: center;">KTP Ayah</th>
                        </tr>
                      </thead>
                      <tbody>
                        <?php $i=1; foreach ($all_data_santri as $santri) : ?>
                          <tr>
                          <td style="text-align: center;"><?= $i++ ?></td>
                            <td><?= $santri->nama ?></td>
                            <td style="text-align: center;"><?= $santri->tempat_lahir ?></td>
                            <td style="text-align: center;"><?= $santri->tanggal_lahir ?></td>
                            <td style="text-align: center;"><?= $santri->jk ?></td>
                            <td style="text-align: center;"><?= $santri->tanggal_masuk ?></td>
                            <td style="text-align: center;"><?= $santri->nama_sekolah ?></td>
                            <td><?= $santri->nama_ibu ?></td>
                            <td><?= $santri->nama_ayah ?></td>
                            <td><?= $santri->alamat ?></td>
                            <td style="text-align: center;"><?= $santri->no_tlpn ?></td>
                            <td style="text-align: center;"><a href="<?= base_url('viewFile/' . $santri->file_kk) ?>" target="_blank"><i class="fa-solid fa-folder-open"></i> Lihat File</a></td>
                            <td style="text-align: center;"><a href="<?= base_url('viewFile/' . $santri->file_ktp1) ?>" target="_blank"><i class="fa-solid fa-folder-open"></i> Lihat File</a></td>
                            <td style="text-align: center;"><a href="<?= base_url('viewFile/' . $santri->file_ktp2) ?>" target="_blank"><i class="fa-solid fa-folder-open"></i> Lihat File</a></td>

                           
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

    <!-- Footer -->
    <footer class="main-footer">
      <div class="pull-right hidden-xs">
        <b>Versi</b> 1.0.0
      </div>
      <strong>Copyright &copy; 2024 <a href="#">A G I S, A. M d. K o m</a>.</strong> All rights reserved.
    </footer>
    <!-- /Footer -->

    <div class="control-sidebar-bg"></div>
  </div>

  <script src="<?php echo base_url('adminlte/bower_components/jquery/dist/jquery.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-ui/jquery-ui.min.js'); ?>"></script>
  <script>
    $.widget.bridge('uibutton', $.ui.button);
  </script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/raphael/raphael.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/morris.js/morris.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/jvectormap/jquery-jvectormap-world-mill-en.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-knob/dist/jquery.knob.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/moment/min/moment.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap-daterangepicker/daterangepicker.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-slimscroll/jquery.slimscroll.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/fastclick/lib/fastclick.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/adminlte.min.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/pages/dashboard.js'); ?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/demo.js'); ?>"></script>
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
  <script>
    $(function () {
      $('#example2').DataTable()
    })
  </script>
<script>
    function filterData() {
        var selectedYear = $('#tahunSelector').val();
        <?php if (session()->get('role') === 'admin'): ?>
            window.location.href = "<?= base_url('view_santri') ?>" + "?tahun=" + selectedYear;
        <?php else: ?>
            window.location.href = "<?= base_url('view_santri') ?>" + "?tahun=" + selectedYear;
        <?php endif; ?>
    }
</script>
</body>
</html>

