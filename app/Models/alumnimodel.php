<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\sekolahmodel;

class alumnimodel extends Model
{
    
    protected $table      = 'alumni';
    protected $primaryKey = 'id_alumni';
    protected $returnType = "object";
    protected $allowedFields = ['nama', 'tempat_lahir', 'tanggal_lahir', 'jk', 'angkatan', 'nama_ibu', 'nama_ayah', 'alamat', 'no_tlpn', 'file_kk', 'file_ktp1', 'file_ktp2'];

    
    public function getTotalalumni()
    {
        return $this->countAll();
    }

    public function getAllYears()
    {
        $query = $this->db->query('SELECT DISTINCT YEAR(angkatan) AS year FROM ' . $this->table);
        $results = $query->getResultArray();
        
        $years = [];
        foreach ($results as $result) {
            $years[$result['year']] = $result['year'];
        }
        
        return $years;
    }
    public function getAllAlumni()
    {
        $alumni = $this->findAll();
        log_message('debug', 'Data Alumni: ' . json_encode($alumni));
        return $alumni;
    }
    public function getAlumniByYear($year)
    {
        return $this->where('angkatan', $year)->findAll();
    }
    protected $validationRules = [
        'nama' => 'required|min_length[3]',
        'tempat_lahir' => 'required',
        'tanggal_lahir' => 'required|valid_date',
        // Tambahkan aturan validasi lainnya sesuai kebutuhan
    ];
    public function isAlumniExists($nama) {
        return $this->db->table('alumni')
                        ->where('nama', $nama)
                        ->countAllResults() > 0;
    }
    public function transferToAlumni($id_santri, $angkatan)
    {
        // Ambil data santri berdasarkan ID
        $santriModel = new \App\Models\SantriModel(); // Pastikan model SantriModel sudah ada
        $santri = $santriModel->find($id_santri);

        // Pastikan data santri ada sebelum mencoba menyimpan
        if ($santri) {
            // Simpan data santri ke alumni
            $this->insert([
                'nama' => $santri->nama,
                'tempat_lahir' => $santri->tempat_lahir,
                'tanggal_lahir' => $santri->tanggal_lahir,
                'jk' => $santri->jk,
                'nama_ibu' => $santri->nama_ibu,
                'nama_ayah' => $santri->nama_ayah,
                'alamat' => $santri->alamat,
                'no_tlpn' => $santri->no_tlpn,
                'angkatan' => $angkatan,
            ]);

            // Jika perlu, Anda bisa menghapus santri dari tabel santri
            $santriModel->delete($id_santri);
        } else {
            throw new \Exception("Santri tidak ditemukan.");
        }
    }
}
