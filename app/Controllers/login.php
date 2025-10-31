<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Login extends BaseController
{
    public function Login()
    {
        return view('login');
    }

    public function processLogin()
{
    $UserModel = new UserModel();

    $username = $this->request->getPost('username');
    $password = $this->request->getPost('password');

    $user = $UserModel->get_data($username, $password);

    // Verifikasi password tanpa hash
    if ($user && $password === $user['password']) {
        session()->set([
            'isLoggedIn' => true,
            'username' => $user['username'],
            'nama' => $user['nama'],
            'id_user' => $user['id_user'],
            'level' => $user['level'],
        ]);

        if ($user['level'] == 'admin') {
            return redirect()->to(base_url('dashboard'));
        } elseif ($user['level'] == 'santri') {
            return redirect()->to(base_url('dashboard_santri'));
        } 
        
      
    } else {
        session()->setFlashdata('gagal', 'Username / Password Salah!!!');
        return redirect()->to(base_url('login'));
    }
}
    public function logout(){
        session()->destroy();
        return redirect()->to(base_url('login'));
    }

    
}
