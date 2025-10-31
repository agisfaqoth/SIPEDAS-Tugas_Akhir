<?php

namespace App\Models;

use CodeIgniter\Model;

class sekolahmodel extends Model
{
    protected $table      = 'sekolah';
    protected $primaryKey = 'id_sekolah';
    protected $returnType = "object";
    protected $allowedFields = ['nama_sekolah', 'npsn', 'alamat_sekolah', 'jenjang_pendidikan'];

    public function getAllsekolah()
    {
        return $this->findAll();
    }

    public function getsekolahById($id)
    {
        return $this->find($id);
    }

    public function createsekolah($data)
    {
        $this->insert($data);
    }

    public function updatesekolah($id, $data)
    {
        $this->update($id, $data);
    }

    public function deletesekolah($id)
    {
        $this->delete($id);
    }
    
}