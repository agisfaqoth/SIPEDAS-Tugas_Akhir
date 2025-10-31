<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\PengaduanModel;

class laporan_pengaduan extends Controller
{
    protected $pengaduanModel;
    protected $db;
    protected $session;

    public function __construct()
    {
        $this->db = db_connect(); // Koneksi database
        $this->pengaduanModel = new PengaduanModel();
        $this->session = session(); // Load session
    }

    public function index()
    {
        // Ambil semua data pengaduan dari database
        $pengaduan = $this->pengaduanModel->findAll();

        // Kirim data ke tampilan (view)
        return view('view_laporan_pengaduan', [
            'all_data_pengaduan' => $pengaduan,
            'isAdmin' => session()->get('isAdmin') ?? false, // Ambil status admin dari session
        ]);
    }

    public function index_user()
    {
        // Ambil user_id dari session
        $user_id = $this->session->get('user_id');

        if (!$user_id) {
            return redirect()->to('/login')->with('errors', 'Silakan login terlebih dahulu.');
        }

        // Ambil laporan pengaduan berdasarkan user yang login
        $pengaduan = $this->pengaduanModel->where('user_id', $user_id)->findAll();

        return view('user/view_laporan_pengaduan2', [
            'fileName' => '',
            'all_data_pengaduan' => $pengaduan,
            'isAdmin' => false, // Asumsi user bukan admin
        ]);
    }

    public function filter()
    {
        $tahun = $this->request->getPost('tahun');
        $role = $this->session->get('role');
        $user_id = $this->session->get('user_id');

        if (!$user_id) {
            return redirect()->to('/login')->with('errors', 'Silakan login terlebih dahulu.');
        }

        // Filter data berdasarkan tahun
        if ($role === 'admin') {
            $data['data_pengaduan'] = $this->pengaduanModel
                ->where('YEAR(tanggal)', $tahun)
                ->findAll();
            $view = 'view_laporan_pengaduan';
        } else {
            $data['data_pengaduan'] = $this->pengaduanModel
                ->where('user_id', $user_id)
                ->where('YEAR(tanggal)', $tahun)
                ->findAll();
            $view = 'user/view_laporan_pengaduan2';
        }

        return view($view, $data);
    }

    public function viewFile($fileName)
    {
        $filePath = WRITEPATH . 'uploads/' . $fileName;

        if (file_exists($filePath)) {
            return $this->response->download($filePath, null);
        } else {
            return redirect()->back()->with('errors', 'File tidak ditemukan.');
        }
    }
}
