<?php

namespace App\Models;

use CodeIgniter\Model;

class PengaduanModel extends Model
{
    protected $table = 'pengaduan';  // Nama tabel
    protected $primaryKey = 'id';  // Kolom primary key
    protected $allowedFields = ['nama', 'no_tlpn', 'pesan'];  // Kolom yang diizinkan untuk disisipkan

    // Opsional: Tentukan aturan validasi jika diperlukan untuk model ini
    protected $validationRules = [
        'nama' => 'required|min_length[3]',
        'no_tlpn' => 'required|numeric|min_length[10]|max_length[15]',
        'pesan' => 'required'
    ];
    

    // Menghitung jumlah total pengaduan baru yang belum dibaca
    public function get_total_pengaduan() {
        return $this->db->where('status', 'unread')
                        ->count_all_results('pengaduan');
    }
    public function delete_pengaduan($id) {
        return $this->db->where('id_pengaduan', $id)->delete('pengaduan');
    }
    
}