<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>S I P E D A S | Dashboard</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/bower_components/bootstrap/dist/css/bootstrap.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/bower_components/font-awesome/css/font-awesome.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/bower_components/Ionicons/css/ionicons.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/dist/css/AdminLTE.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/plugins/jvectormap/jquery-jvectormap-1.2.2.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.min.css'); ?>">
  <link rel="stylesheet" href="<?php echo base_url('adminlte/dist/css/skins/_all-skins.min.css'); ?>">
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
      font-size: 30px;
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
      background-color: #3498db;
    }

    .button-dataalumni{
      background-color: #3498db;
    }

    .button-laporan {
      background-color: #F44336;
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
    .main-footer {
      background-color: #f9f9f9;
      border-top: 1px solid #d2d6de;
      color: #444;
      padding: 10px 20px;
      position: fixed;
      bottom: 0;
      width: 100%;
    }
    .nav-header {
      display: block;
    }
   
.notifications-menu .header,
.notifications-menu .footer {
  justify-content: center;
  text-align: center;
  padding: 10px 0; 
}

    
  </style>
</head>
<body class="hold-transition skin-blue sidebar-mini">
  <div class="wrapper">
    <!-- Header -->
    <header class="main-header">
      <a href="#" class="logo">
        <span class="logo-mini">
          <img src="<?php echo base_url('dist/img/logo.png'); ?>" class="img-circle" alt="User Image" style="width: 47px; height: auto; margin: 0 auto;">
        </span>
        <span class="logo-lg">
          <img src="<?php echo base_url('dist/img/logo.png'); ?>" class="img-circle" style="width: 40px; height: auto; margin-right: 10px;">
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
                <span class="hidden-xs">Hi, <?= session()->get('nama');?></span>
              </a>
            </li>
            <div class="navbar-custom-menu">
          <ul class="nav navbar-nav">
            <li class="dropdown notifications-menu">
              <a href="#" class="dropdown-toggle" data-toggle="dropdown">
                <i class="fa fa-bell"></i>
                <span class="label label-warning" id="notif-count">0</span>
              </a>
              <ul class="dropdown-menu">
                <li class="header">Anda memiliki <span id="notif-total">0</span> pengaduan baru</li>
                <li>
                  <ul class="menu" id="notif-list">
                  </ul>
                </li>
                <li class="footer"><a href="<?= base_url('view_laporan_pengaduan'); ?>">Lihat Semua</a></li>
              </ul>
            </li>
            <li>
              <a href="#" data-toggle="control-sidebar"><i class="fa fa-gears"></i></a>
            </li>
          </ul>
        </div>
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
          <i class="fas fa-file-export"></i> <span>Laporan pengaduan</span>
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

    <!-- Content Wrapper. Contains page content -->
    <div class="content-wrapper">
      <!-- Content Header (Page header) -->
      <section class="content-header">
        <ol class="breadcrumb">
          <li><a href="<?php echo base_url('dashboard');?>"><i class="fa fa-home"></i> Home</a></li>
          <li class="active">Dashboard</li>
        </ol>
      </section>

      <!-- Main content -->
      <section class="content">
        <!-- Dashboard Content -->
        <div class="dashboard">
          <img src="<?php echo base_url()?>dist/img/logo.png" alt="AdminLTE Logo" style="width:210px; height: 210px;">
          <br/>
          <br/>
          <br/>
          <div class="judul">Sistem Informasi Pengolahan Data Santri Pondok Pesantren Ibnu Zain</div>
          <div class="button-container">
            <a href="<?php echo site_url('view_santri');?>" class="button button-datasantri nav-link">Data Santri</a>
            <a href="<?php echo base_url('view_laporan_santri')?>" class="button button-laporan nav-link">Laporan</a>
            <a href="<?php echo site_url('view_alumni');?>" class="button button-dataalumni nav-link">Data Alumni</a>
          </div>
        </div>

        <!-- Stats Boxes -->
        <div class="stats-container">
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?= $total_santri;?></h3>
              <p>Total Data Santri</p>
            </div>
            <div class="icon">
              <i class="ion ion-ios-email-outline"></i>
            </div>
            <a href="<?php echo base_url('view_santri');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
          </div>
          <div class="small-box bg-green">
            <div class="inner">
              <h3><?= $total_alumni;?></h3>
              <p>Total Data Alumni</p>
            </div>
            <div class="icon">
              <i class="ion ion-ios-paperplane-outline"></i>
            </div>
            <a href="<?php echo base_url('view_alumni');?>" class="small-box-footer">More info <i class="fa fa-arrow-circle-right"></i></a>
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

    <!-- Control Sidebar -->
    <div class="control-sidebar-bg"></div>
  </div>

  <!-- JavaScript files -->
  <script src="<?php echo base_url('adminlte/bower_components/jquery/dist/jquery.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-ui/jquery-ui.min.js');?>"></script>
  <script>
    $.widget.bridge('uibutton', $.ui.button);
  </script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap/dist/js/bootstrap.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/raphael/raphael.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/morris.js/morris.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-sparkline/dist/jquery.sparkline.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/jvectormap/jquery-jvectormap-1.2.2.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/jvectormap/jquery-jvectormap-world-mill-en.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-knob/dist/jquery.knob.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/moment/min/moment.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap-daterangepicker/daterangepicker.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/bootstrap-datepicker/dist/js/bootstrap-datepicker.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery-slimscroll/jquery.slimscroll.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/fastclick/lib/fastclick.js');?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/adminlte.min.js');?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/pages/dashboard.js');?>"></script>
  <script src="<?php echo base_url('adminlte/dist/js/demo.js');?>"></script>
  <script src="<?php echo base_url('adminlte/bower_components/jquery/dist/jquery.min.js');?>"></script>
  <script>
    function loadNotifications() {
  $.ajax({
    url: "<?php echo base_url('pengaduan/notifikasi'); ?>", // Pastikan URL ini benar
    method: "GET",
    dataType: "json",
    success: function(response) {
      // Menampilkan jumlah total notifikasi
      $("#notif-count").text(response.total);
      $("#notif-total").text(response.total);

      // Membuat daftar notifikasi dan menampilkannya
      let notifList = "";
      if (response.data.length > 0) {
        response.data.forEach(notif => {
          notifList += `<li><a href='<?php echo base_url('view_laporan_pengaduan'); ?>'><i class='fa fa-warning text-red'></i> ${notif.judul}</a></li>`;
        });
      } else {
        notifList = "<li><a href='#'>Tidak ada notifikasi baru</a></li>";
      }
      $("#notif-list").html(notifList);
    }
  });
}
$(document).ready(function() {
  loadNotifications();
  setInterval(loadNotifications, 5000); // Memuat ulang setiap 5 detik
});

  </script>
</body>
</html>