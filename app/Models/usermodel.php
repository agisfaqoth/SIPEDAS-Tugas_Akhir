<?php

namespace App\Models;

use CodeIgniter\Model;

class UserModel extends Model
{
    protected $table = "users";
    protected $primaryKey = "id_user";
    protected $returnType = "array"; // Ubah tipe pengembalian ke array
    protected $allowedFields = ['username', 'password', 'nama', 'level'];

    public function get_data($username)
    {
        return $this->where('username', $username)->first();
    }
}
