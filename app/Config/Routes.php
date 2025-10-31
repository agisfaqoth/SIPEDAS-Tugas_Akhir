<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Login::login');
$routes->get('/login', 'Login::login');
$routes->get('/logout', 'Login::logout');
$routes->post('/processLogin', 'Login::processLogin');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('registerSantri', 'RegisterSantri::index'); // Untuk menampilkan form
$routes->post('registerSantri/save', 'RegisterSantri::save'); // Proses penyimpanan

$routes->get('/', 'Dashboard::index');
$routes->get('dashboard', 'Dashboard::index');
$routes->get('dashboard_santri', 'Dashboard::index_santri');

$routes->get('/view_santri', 'santri::index');
$routes->get('/view_santri1', 'santri::index_santri');
$routes->get('/view_santri2', 'santri::index_santri1');
$routes->get('santri/filter', 'santri::filter');
$routes->get('/add_santri', 'santri::add_santri');
$routes->post('/proses_add_santri', 'santri::proses_add_santri');
$routes->get('/add_santri1', 'santri::add_santri1');
$routes->post('/proses_add_santri1', 'santri::proses_add_santri1');
$routes->get('/delete_santri/(:any)', 'santri::delete_santri/$1');
$routes->get('/edit_santri/(:any)', 'santri::edit_santri/$1');
$routes->post('/proses_edit_santri', 'santri::proses_edit_santri');
$routes->get('edit_santri1/(:num)', 'Santri::edit_santri1/$1');
$routes->post('proses_edit_santri1', 'Santri::proses_edit_santri1');
$routes->get('/print_santri', 'santri::print_santri');
$routes->get('print_santri', 'Santri::print_santri');



$routes->get('/view_laporan_santri', 'laporan_santri::index');
$routes->get('user/view_laporan_santri2', 'laporan_santri::index_user');
$routes->get('laporan_santri/filter', 'laporan_santri::filter');

$routes->get('/view_alumni', 'alumni::index');
$routes->get('/view_alumni1', 'alumni::index_alumni');
$routes->get('/view_alumni2', 'alumni::index_alumni1');
$routes->get('alumni/filter', 'alumni::filter');
$routes->get('/add_alumni', 'alumni::add_alumni');
$routes->post('/proses_add_alumni', 'alumni::proses_add_alumni');
$routes->get('/add_alumni1', 'alumni::add_alumni1');
$routes->post('/proses_add_alumni1', 'alumni::proses_add_alumni1');
$routes->get('/delete_alumni/(:any)', 'alumni::delete_alumni/$1');
$routes->get('/edit_alumni/(:any)', 'alumni::edit_alumni/$1');
$routes->post('/proses_edit_alumni', 'alumni::proses_edit_alumni');
$routes->get('/print_alumni', 'alumni::print_alumni');
$routes->get('print_alumni', 'alumni::print_alumni');

$routes->get('/view_laporan_alumni', 'laporan_alumni::index');
$routes->get('user/view_laporan_alumni2', 'laporan_alumni::index_user');
$routes->get('laporan_alumni/filter', 'laporan_alumni::filter');

$routes->get('/view_sekolah', 'sekolah::index');
$routes->get('user/view_sekolah2', 'sekolah::index_user');
$routes->get('sekolah/filter', 'sekolah::filter');
$routes->get('/add_sekolah', 'sekolah::add_sekolah');
$routes->post('/proses_add_sekolah', 'sekolah::proses_add_sekolah');
$routes->get('/delete_sekolah/(:any)', 'sekolah::delete_sekolah/$1');
$routes->get('/edit_sekolah/(:any)', 'sekolah::edit_sekolah/$1');
$routes->post('/proses_edit_sekolah', 'sekolah::proses_edit_sekolah');

$routes->get('/register2', 'Register::register2');
$routes->get('/view_user', 'Register::index');
$routes->post('/prosesRegistrasi', 'Register::prosesRegistrasi');
$routes->get('/edit_data_user/(:any)', 'Register::edit_data_user/$1');
$routes->post('/proses_edit_user', 'Register::proses_edit_user');
$routes->get('/edit_user/(:any)', 'Register::edit_user/$1');
$routes->get('/delete_data_user/(:any)', 'Register::delete_data_user/$1');
$routes->get('user/view_user', 'Register::index_user');
$routes->post('proses_add_user', 'Register::proses_add_user');

$routes->get('/viewFile/(:segment)', 'santri::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'santri2::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'alumni::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'alumni2::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'sekolah::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'Laporan_santri::viewFile/$1');
$routes->get('/viewFile/(:segment)', 'Laporan_alumni::viewFile/$1');

$routes->get('santri/transferToAlumni/(:num)', 'Santri::transferToAlumni/$1');
$routes->get('/view_alumni', 'AlumniController::viewAlumni');
$routes->post('transfer_to_alumni', 'Alumni::transfer_to_alumni');
$routes->post('santri/transferToAlumni', 'Alumni::transfer_to_alumni');

$routes->get('lupa-password', 'LupaPassword::index');
$routes->post('lupa-password/send-otp', 'LupaPassword::sendOtp');
$routes->get('verifikasi-otp', 'LupaPassword::verifikasiOtp');
$routes->post('verifikasi-otp/proses', 'LupaPassword::prosesVerifikasiOtp');
$routes->get('reset-password', 'LupaPassword::resetPassword');
$routes->post('reset-password/update', 'LupaPassword::updatePassword');
$routes->post('sendOtp', 'AuthController::sendOtp');
$routes->get('otp-sent', 'AuthController::otpSent');
$routes->post('reportForgotPassword', 'AuthController::reportForgotPassword');


$routes->post('pengaduan', 'Pengaduan::kirim'); // pastikan methodnya adalah 'kirim' bukan 'submitPengaduan'
$routes->get('view_pengaduan', 'Pengaduan::index'); // Untuk menampilkan form pengaduan
$routes->post('view_pengaduan', 'Pengaduan::kirim'); // Untuk kirim pengaduan

// Rute untuk mengirim pengaduan
$routes->post('pengaduan/kirim', 'Pengaduan::kirim');
$routes->get('laporan_pengaduan', 'LaporanPengaduan::index');

$routes->get('/view_laporan_pengaduan', 'laporan_pengaduan::index');
$routes->get('user/view_laporan_pengaduan2', 'laporan_pengaduan::index_user');
$routes->get('laporan_pengaduan/filter', 'laporan_pengaduan::filter');

$routes->get('/laporan_pengaduan', 'laporan_lengaduan::index');
$routes->get('/laporan_pengaduan/user', 'laporan_pengaduan::index_user');
$routes->post('/laporan_pengaduan/filter', 'laporan_pengaduan::filter');
$routes->get('/laporan_pengaduan/file/(:any)', 'laporan_pengaduan::viewFile/$1');

