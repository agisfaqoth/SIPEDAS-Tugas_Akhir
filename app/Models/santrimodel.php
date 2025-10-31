<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Models\sekolahmodel;

class santrimodel extends Model
{
    
    protected $table      = 'santri';
    protected $primaryKey = 'id_santri';
    protected $returnType = "object";
    protected $allowedFields = ['nama', 'tempat_lahir', 'tanggal_lahir', 'jk', 'tanggal_masuk', 'id_sekolah', 'nama_ibu', 'nama_ayah', 'alamat', 'no_tlpn', 'file_kk', 'file_ktp1', 'file_ktp2', 'user_id'];

    
    public function getTotalsantri()
    {
        return $this->countAll();
    }

    public function getAllYears()
    {
        $query = $this->db->query('SELECT DISTINCT YEAR(tanggal_masuk) AS year FROM ' . $this->table);
        $results = $query->getResultArray();
        
        $years = [];
        foreach ($results as $result) {
            $years[$result['year']] = $result['year'];
        }
        
        return $years;
    }
    public function get_sekolah()
    {
        $query = $this->db->query("SELECT * FROM sekolah");
        return $query->getResultArray();
    }
    public function sekolah()
{
    return $this->belongsTo('App\Models\sekolah', 'id_sekolah');
}

public function isSantriExists($nama)
{
    return $this->where('nama', $nama)->first() !== null;
}

public function isSantriExistsForUser($userId)
{
    return $this->where('user_id', $userId)->first() !== null;
}
public function isSantriExists1($nama) {
    return $this->db->table('santri')
                    ->where('nama', $nama)
                    ->countAllResults() > 0;
}

public function transferToAlumni($id_santri) {
    // Memulai transaksi
    $this->db->transBegin();

    // Step 1: Ambil data santri untuk diinsert ke alumni
    $santriData = $this->db->query("SELECT * FROM santri WHERE id_santri = ?", [$id_santri])->getRow();

    if (!$santriData) {
        log_message('error', 'Santri ID ' . $id_santri . ' tidak ditemukan.');
        return false; // Santri tidak ditemukan
    }

    // Ambil angkatan dari tabel alumni (misalnya berdasarkan tahun masuk yang relevan)
    $angkatan = $this->db->query("SELECT angkatan FROM alumni WHERE id_alumni = ?", [$santriData->id_santri])->getRow();
    
    // Jika angkatan ditemukan, ambil nilainya
    $angkatanValue = $angkatan ? $angkatan->angkatan : null;

    // Log data yang akan dipindahkan
    log_message('info', 'Data yang akan dipindahkan: ' . json_encode($santriData));

    // Insert into alumni
    $insertQuery = "
        INSERT INTO alumni (id_alumni, nama, tempat_lahir, tanggal_lahir, jk, angkatan, nama_ibu, nama_ayah, alamat, no_tlpn, file_kk, file_ktp1, file_ktp2)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ";
    $result = $this->db->query($insertQuery, [
        $santriData->id_santri, 
        $santriData->nama,
        $santriData->tempat_lahir,
        $santriData->tanggal_lahir,
        $santriData->jk,
        $angkatanValue ? $angkatanValue : $santriData->tanggal_masuk, // Gunakan angkatan atau tanggal masuk
        $santriData->nama_ibu,
        $santriData->nama_ayah,
        $santriData->alamat,
        $santriData->no_tlpn,
        $santriData->file_kk,
        $santriData->file_ktp1,
        $santriData->file_ktp2
    ]);

    // Log hasil insert
    log_message('info', 'Hasil insert ke alumni: ' . $this->db->affectedRows());

    // Periksa hasil insert
    if ($this->db->affectedRows() === 0) {
        $this->db->transRollback();
        return false;
    }

    // Step 2: Hapus dari santri
    $deleteQuery = "DELETE FROM santri WHERE id_santri = ?";
    $this->db->query($deleteQuery, [$id_santri]);

    // Log hasil delete
    log_message('info', 'Hasil delete dari santri: ' . $this->db->affectedRows());

    // Cek hasil delete
    if ($this->db->affectedRows() === 0) {
        $this->db->transRollback();
        return false;
    }

    // Commit jika tidak ada kesalahan
    $this->db->transCommit();
    return true;
}


}
