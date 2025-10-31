<?php
$selectedYear = isset($_GET['tahun']) ? $_GET['tahun'] : '';
?>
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
          <i class="fas fa-inbox"></i> <span>Laporan Data santri</span>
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
<br/>
    <section class="content-header">
      <h1 style="font-size: 2.5em;"><b>UPDATE DATA SANTRI</b> </h1>
      <ol class="breadcrumb">
        <li><a href="<?= base_url('dashboard'); ?>"><i class="fa fa-home"></i> Home</a></li>
        <li class="active">Update Data Santri</li>
      </ol>
    </section>
    <br/>

    <section class="content">
    <div class="row">
        <div class="col-md-12">
            <div class="box box-primary">
                <form role="form" action="<?= base_url('proses_edit_santri')?>" method="post" enctype="multipart/form-data">
                    <div class="box-body">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="nama">Nama</label>
                                    <input type="text" class="form-control" id="nama" name="nama" value="<?= $santri->nama?>">
                                </div>
                                <div class="form-group">
                                    <label for="tempat_lahir">Tempat Lahir</label>
                                    <input type="text" class="form-control" id="tempat_lahir" name="tempat_lahir" value="<?= $santri->tempat_lahir?>">
                                </div>
                                <div class="form-group">
                                    <label for="tanggal_lahir">Tanggal Lahir</label>
                                    <input type="date" class="form-control" id="tanggal_lahir" name="tanggal_lahir" value="<?= $santri->tanggal_lahir?>">
                                </div>
                                <div class="form-group">
                                    <label for="jk">Jenis Kelamin</label>
                                    <select class="form-control" id="jk" name="jk">
                                        <option value="">Pilih Jenis Kelamin</option>
                                        <option value="L" <?= $santri->jk == 'L'? 'selected' : ''?>>Laki-Laki</option>
                                        <option value="P" <?= $santri->jk == 'P'? 'selected' : ''?>>Perempuan</option>
                                    </select>
                                </div>
                                <div class="form-group">
                                    <label for="sekolah">Sekolah</label>
                                    <select class="form-control" id="sekolah" name="id_sekolah">
                                        <?php foreach ($sekolah as $i) {?>
                                            <option value="<?php echo $i['id_sekolah']?>"><?php echo $i['nama_sekolah']?></option>
                                        <?php }?>
                                    </select>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-group">
                                    <label for="tanggal_masuk">Tanggal Masuk</label>
                                    <input type="date" class="form-control" id="tanggal_masuk" name="tanggal_masuk" value="<?= $santri->tanggal_masuk?>">
                                </div>
                                <div class="form-group">
                                    <label for="nama_ibu">Nama Ibu</label>
                                    <input type="text" class="form-control" id="nama_ibu" name="nama_ibu" value="<?= $santri->nama_ibu?>">
                                </div>
                                <div class="form-group">
                                    <label for="nama_ayah">Nama Ayah</label>
                                    <input type="text" class="form-control" id="nama_ayah" name="nama_ayah" value="<?= $santri->nama_ayah?>">
                                </div>
                                <div class="form-group">
                                    <label for="alamat">Alamat</label>
                                    <input type="text" class="form-control" id="alamat" name="alamat" value="<?= $santri->alamat?>">
                                </div>
                                <div class="form-group">
                                    <label for="no_tlpn">No. Telepon</label>
                                    <input type="text" class="form-control" id="no_tlpn" name="no_tlpn" value="<?= $santri->no_tlpn?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="box-footer">
                          <input type="hidden" name="id_santri" value="<?= $santri->id_santri ?>">
                          <button type="submit" class="btn btn-primary">Simpan</button>
                          <a href="javascript:history.back()" class="btn btn-danger">Batal</a>
                    </div>
                  </form>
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



</body>
</html>

