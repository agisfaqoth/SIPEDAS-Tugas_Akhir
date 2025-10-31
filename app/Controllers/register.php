<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Register extends BaseController
{
    protected $userModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $all_data_user = $this->userModel->findAll();
        return view('view_user', ['all_data_user' => $all_data_user]);
    }

    public function index_user()
    {
        $all_data_user = $this->userModel->findAll();
        return view('user/view_user2', ['all_data_user' => $all_data_user]);
    }

    public function register2()
    {
        $level = session()->get('level');
        return view('register2', ['level' => $level]);
    }

    public function proses_add_user()
    {
        $validation = \Config\Services::validation();
        $validation->setRules([
            'username' => 'required|min_length[5]|max_length[50]',
            'password' => 'required|min_length[5]',
            'retype_password' => 'required|matches[password]',
            'nama' => 'required',
            'level' => 'required|in_list[admin,santri]'
        ]);

        // Run validation
        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');
        $nama = $this->request->getPost('nama');
        $level = $this->request->getPost('level');

        // Hash the password
        $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

        $userData = [
            'username' => $username,
            'password' => $password,
            'nama' => $nama,
            'level' => $level
        ];

        // Insert user data into the database
        $this->userModel->insert($userData);

        // Redirect to the appropriate page with a success message
        return redirect()->to(base_url('view_user'))->with('success', 'Data user berhasil ditambahkan');
    }

    public function edit_user($id_user = false)
    {
        $user = $this->userModel->find($id_user);
        return view('edit_user', ['user' => $user]);
    }

	public function proses_edit_user()
{
    $rules = [
        'username_baru' => 'required|min_length[5]|max_length[50]',
        'password_baru' => 'permit_empty|min_length[5]|matches[retype_password_baru]',
        'retype_password_baru' => 'permit_empty',
        'nama_baru' => 'required',
        'level' => 'required|in_list[admin,santri]'
    ];

    if (!$this->validate($rules)) {
        return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
    }

    $id = $this->request->getPost('id_user');
    $usernameBaru = $this->request->getPost('username_baru');
    $passwordBaru = $this->request->getPost('password_baru');
    $namaBaru = $this->request->getPost('nama_baru');
    $levelBaru = $this->request->getPost('level');

    $data = [
        'username' => $usernameBaru,
        'nama' => $namaBaru,
        'level' => $levelBaru
    ];

    // Update password only if provided
    if (!empty($passwordBaru)) {
        $data['password'] = $passwordBaru; // Save password as plaintext
    }

    $this->userModel->update($id, $data);

    return redirect()->to(base_url('view_user'))->with('success', 'Data pengguna berhasil diupdate');
}


    public function delete_data_user($id_user = false)
    {
        if ($id_user) {
            $this->userModel->delete($id_user);
            return redirect()->to(base_url('view_user'))->with('success', 'Data berhasil dihapus!');
        } else {
            return redirect()->to(base_url('view_user'))->with('error', 'ID pengguna tidak ditemukan.');
        }
    }
}