<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PengaduanModel;

class AdminController extends Controller
{
    public function laporanPengaduan()
    {
        // Ambil semua laporan pengaduan dari database
        $pengaduanModel = new PengaduanModel();
        $laporan = $pengaduanModel->findAll();

        // Kirim data laporan ke view
        return view('admin/laporan_pengaduan', ['laporan' => $laporan]);
    }
}
