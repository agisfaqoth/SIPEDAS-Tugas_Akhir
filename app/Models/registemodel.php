<?php

namespace App\Models;

use CodeIgniter\Model;

class RegisterModel extends Model
{
    protected $table = 'register';  // Nama tabel untuk pendaftaran
    protected $primaryKey = 'id_register'; // Primary key
    protected $allowedFields = ['username', 'password', 'nama']; // Fields yang boleh diisi
    protected $returnType = 'array'; // Mengembalikan data dalam bentuk array

    // Untuk mendapatkan data berdasarkan username
    public function getDataByUsername($username)
    {
        return $this->where('username', $username)->first();
    }
}
