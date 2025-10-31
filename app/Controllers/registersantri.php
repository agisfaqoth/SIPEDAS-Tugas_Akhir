<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class RegisterSantri extends Controller
{
    public function index()
    {
        return view('registerSantri');
    }

    public function save()
    {
        // Validasi data form
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|is_unique[users.username]',
            'password' => 'required|min_length[6]',
            'nama' => 'required',
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            // Menyimpan error untuk ditampilkan
            return redirect()->to('/registerSantri')->withInput()->with('errors', $validation->getErrors());
        }

        // Menyimpan data santri
        $userModel = new UserModel();
        $userData = [
            'username' => $this->request->getPost('username'),
            'password' => $this->request->getPost('password'),  // Jangan hash password
            'nama' => $this->request->getPost('nama'),
            'level' => 'santri',  // Level santri
        ];
        
        // Simpan data ke tabel users
        $userModel->save($userData);

        // Set pesan sukses
        session()->setFlashdata('success', 'Pendaftaran berhasil! Silakan login.');

        return redirect()->to('/registerSantri');
    }
}
