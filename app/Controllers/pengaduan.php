<?php

namespace App\Controllers;

use App\Models\PengaduanModel;
use CodeIgniter\Controller;

class Pengaduan extends Controller
{
    protected $pengaduanModel;

    public function __construct()
    {
        $this->pengaduanModel = new PengaduanModel();
    }

    // Menampilkan form pengaduan
    public function index()
    {
        // Menampilkan form pengaduan dengan pesan sukses atau error jika ada
        $data = [
            'success' => session()->getFlashdata('success'),
            'errors' => session()->getFlashdata('errors'),
        ];
        return view('view_pengaduan', $data); // Pastikan view ini ada di folder 'app/Views'
    }

    // Menangani pengiriman form pengaduan
    public function kirim()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'nama' => 'required|min_length[3]',
            'no_tlpn' => 'required|numeric|min_length[10]|max_length[15]',
            'pesan' => 'required'
        ]);

        // Validasi input form
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        // Menyimpan data pengaduan ke database
        $this->pengaduanModel->insert([
            'nama' => $this->request->getPost('nama'),
            'no_tlpn' => $this->request->getPost('no_tlpn'),
            'pesan' => $this->request->getPost('pesan'),
        ]);

        // Mengarahkan kembali dengan pesan sukses
        return redirect()->to('view_pengaduan')->with('success', 'Pengaduan telah dikirim!');
    }
    public function delete_pengaduan($id) {
        $this->load->model('PengaduanModel');
        
        // Pastikan ID ada
        if ($this->PengaduanModel->delete_pengaduan($id)) {
            $this->session->set_flashdata('success', 'Data pengaduan berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data pengaduan.');
        }
        
        redirect('view_laporan_pengaduan');
    }
    
    
}
