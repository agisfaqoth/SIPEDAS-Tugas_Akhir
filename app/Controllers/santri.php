<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\santrimodel;

class santri extends Controller {

    protected $santrimodel;

  
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger) {
        parent::initController($request, $response, $logger);
        $this->db = db_connect(); // Load the database connection
        $this->santrimodel = new santrimodel();
    }
    public function index() {
        $builder = $this->db->table('santri');
        $builder->select('santri.*, sekolah.*');
        $builder->join('sekolah', 'santri.id_sekolah = sekolah.id_sekolah');
        $santri = $builder->get()->getResult();
    
        $all_data_santri = $this->santrimodel->findAll();
        
        $years = $this->santrimodel->getAllYears();
        
        $selectedYear = $this->request->getGet('tahun_masuk')?? '';
    
        $isAdmin = true; 
    
        return view('view_santri', [
            'all_data_santri' => $santri, // Note: I changed this line
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }



    public function index_santri() {
        $builder = $this->db->table('santri');
        $builder->select('santri.*, sekolah.*');
        $builder->join('sekolah', 'santri.id_sekolah = sekolah.id_sekolah');
        $santri = $builder->get()->getResult();
    
        $all_data_santri = $this->santrimodel->findAll();
        
        $years = $this->santrimodel->getAllYears();
        
        $selectedYear = $this->request->getGet('tahun_masuk')?? '';
    
        $isAdmin = true; 
    
        return view('view_santri1', [
            'all_data_santri' => $santri, // Note: I changed this line
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function index_santri1() {
        $builder = $this->db->table('santri');
        $builder->select('santri.*, sekolah.*');
        $builder->join('sekolah', 'santri.id_sekolah = sekolah.id_sekolah');
        $santri = $builder->get()->getResult();
    
        $all_data_santri = $this->santrimodel->findAll();
        
        $years = $this->santrimodel->getAllYears();
        
        $selectedYear = $this->request->getGet('tahun_masuk')?? '';
    
        $isAdmin = true; 
    
        return view('view_santri2', [
            'all_data_santri' => $santri, // Note: I changed this line
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function filter()
    {
        $tahun = $this->request->getPost('tahun');
        $isAdmin = $this->session->get('role') === 'admin';

        if ($isAdmin) {
            $data['data_santri'] = $this->santrimodel->getAllData();
            $view = 'view_santri1'; 
        } else {
            if (!empty($tahun)) {
                $data['data_santri'] = $this->santrimodel->getDataFilteredByTahun($tahun);
            } else {
                $data['data_santri'] = $this->santrimodel->getAllData();
            }
            $view = 'user/view_santri2'; 
        }

        return view($view, $data);
    }

    public function add_santri() {
        $level = session()->get('level'); 
        $sekolah = $this->santrimodel->get_sekolah(); // Get the sekolah data from the model
        return view('add_santri', ['level' => $level, 'sekolah' => $sekolah]); // Pass the sekolah data to the view
    }

    public function proses_add_santri()
    {
        $postData = $this->request->getPost();
    
        // Cek apakah santri dengan nama yang sama sudah ada
        if ($this->santrimodel->isSantriExists1($postData['nama'])) {
            session()->setFlashdata('error', 'Nama ' . $postData['nama'] . ' sudah ada. Silakan masukkan nama lain.');
            return redirect()->to(site_url('view_santri'));
        }
    
        $files_to_upload = [
            'file_kk' => 'File KK',
            'file_ktp1' => 'File KTP 1',
            'file_ktp2' => 'File KTP 2',
        ];
    
        foreach ($files_to_upload as $field => $label) {
            if ($file = $this->request->getFile($field)) {
                if ($file->isValid()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH . 'uploads', $newName);
                    $postData[$field] = $newName;
                } else {
                    session()->setFlashdata('error', 'File ' . $label . ' tidak valid');
                    return redirect()->to(site_url('view_santri'));
                }
            }
        }
    
        try {
            $this->santrimodel->insert($postData);
            session()->setFlashdata('success', 'Data berhasil ditambahkan!');
            return redirect()->to(site_url('view_santri'));
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambahkan data: ' . $e->getMessage());
            return redirect()->to(site_url('view_santri'));
        }
    }    

public function add_santri1() {
    $level = session()->get('level'); 
    $sekolah = $this->santrimodel->get_sekolah(); // Get the sekolah data from the model
    return view('add_santri1', ['level' => $level, 'sekolah' => $sekolah]); // Pass the sekolah data to the view
}

public function proses_add_santri1()
{
    $postData = $this->request->getPost();
    $userId = session()->get('id_user'); // Pastikan Anda mengambil id_user, bukan user_id
    $level = session()->get('level');

    // Jika level pengguna adalah santri, periksa apakah sudah pernah menambahkan data santri
    if ($level == 'santri') {
        $existingSantri = $this->santrimodel->isSantriExistsForUser($userId);
        if ($existingSantri) {
            session()->setFlashdata('error', 'Anda hanya bisa menambahkan data santri sekali saja.');
            return redirect()->to(site_url('view_santri1'));
        }
    }

    // Periksa apakah santri sudah ada berdasarkan nama
    if ($this->santrimodel->isSantriExists($postData['nama'])) {
        session()->setFlashdata('error', 'Data santri dengan nama ' . $postData['nama'] . ' sudah ada.');
        return redirect()->to(site_url('view_santri1'));
    }

    // Array untuk mengupload file
    $files_to_upload = [
        'file_kk' => 'File KK',
        'file_ktp1' => 'File KTP 1',
        'file_ktp2' => 'File KTP 2',
    ];

    // Proses upload file
    foreach ($files_to_upload as $field => $label) {
        if ($file = $this->request->getFile($field)) {
            if ($file->isValid()) {
                $newName = $file->getRandomName();
                $file->move(WRITEPATH . 'uploads', $newName);
                $postData[$field] = $newName;
            } else {
                session()->setFlashdata('error', 'File ' . $label . ' tidak valid');
                return redirect()->to(site_url('view_santri1'));
            }
        }
    }

    // Tambahkan informasi tentang siapa yang membuat data
    $postData['user_id'] = $userId;

    try {
        $this->santrimodel->insert($postData);
        session()->setFlashdata('success', 'Data berhasil ditambahkan!');
        return redirect()->to(site_url('view_santri1'));
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal menambahkan data: ' . $e->getMessage());
        return redirect()->to(site_url('view_santri1'));
    }
}


    public function edit_santri($id_santri)
{
    $santri = $this->santrimodel->find($id_santri);
    $sekolah = $this->santrimodel->get_sekolah();

    return view('edit_santri', [
        'santri' => $santri,
        'sekolah' => $sekolah,
    ]);
}

public function proses_edit_santri()
{
    $postData = $this->request->getPost();
    $id_santri = $postData['id_santri'];

    $santri = $this->santrimodel->find($id_santri);

  
    $data = [
        'nama' => $postData['nama'],
        'tempat_lahir' => $postData['tempat_lahir'],
        'tanggal_lahir' => $postData['tanggal_lahir'],
        'jk' => $postData['jk'],
        'tanggal_masuk' => $postData['tanggal_masuk'],
        'id_sekolah' => $postData['id_sekolah'],
        'nama_ibu' => $postData['nama_ibu'],
        'nama_ayah' => $postData['nama_ayah'],
        'alamat' => $postData['alamat'],
        'no_tlpn' => $postData['no_tlpn'],
    ];

    try {
        $this->santrimodel->update($id_santri, $data);
        session()->setFlashdata('success', 'Data Santri berhasil diupdate!');
        return redirect()->to(site_url('view_santri'));
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal mengupdate data: '. $e->getMessage());
        return redirect()->to(site_url('view_santri'));
    }
}

public function edit_santri1($id_santri)
{
    $santri = $this->santrimodel->find($id_santri);
    $userId = session()->get('id_user'); // Ambil user_id dari session

    // Cek apakah santri yang sedang diedit adalah milik pengguna yang sedang login
    if ($santri->user_id != $userId) { // Ubah ini
        session()->setFlashdata('error', 'Anda tidak berhak mengedit data santri ini.');
        return redirect()->to(site_url('view_santri1'));
    }

    $sekolah = $this->santrimodel->get_sekolah();

    return view('edit_santri1', [
        'santri' => $santri,
        'sekolah' => $sekolah,
    ]);
}

public function proses_edit_santri1()
{
    $postData = $this->request->getPost();
    $id_santri = $postData['id_santri'];
    $santri = $this->santrimodel->find($id_santri);
    $userId = session()->get('id_user'); // Ambil user_id dari session

    // Cek apakah santri yang sedang diedit adalah milik pengguna yang sedang login
    if ($santri->user_id != $userId) { // Ubah ini
        session()->setFlashdata('error', 'Anda tidak berhak mengedit data santri ini.');
        return redirect()->to(site_url('view_santri1'));
    }

    $data = [
        'nama' => $postData['nama'],
        'tempat_lahir' => $postData['tempat_lahir'],
        'tanggal_lahir' => $postData['tanggal_lahir'],
        'jk' => $postData['jk'],
        'tanggal_masuk' => $postData['tanggal_masuk'],
        'id_sekolah' => $postData['id_sekolah'],
        'nama_ibu' => $postData['nama_ibu'],
        'nama_ayah' => $postData['nama_ayah'],
        'alamat' => $postData['alamat'],
        'no_tlpn' => $postData['no_tlpn'],
    ];

    try {
        $this->santrimodel->update($id_santri, $data);
        session()->setFlashdata('success', 'Data Santri berhasil diupdate!');
        return redirect()->to(site_url('view_santri1'));
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal mengupdate data: '. $e->getMessage());
        return redirect()->to(site_url('view_santri1'));
    }
}

public function delete_santri($id_santri)
{
    $santri = $this->santrimodel->find($id_santri);
    if ($santri) {
        $files_to_delete = [
            $santri->file_kk,
            $santri->file_ktp1,
            $santri->file_ktp2,
        ];
        foreach ($files_to_delete as $file) {
            if (!empty($file)) {
                $file_path = WRITEPATH. 'uploads/'. $file;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }
        $this->santrimodel->delete($id_santri);
        session()->setFlashdata('success', 'Data Santri berhasil dihapus!');
        return redirect()->to(site_url('view_santri'));
    } else {
        session()->setFlashdata('error', 'Data Santri tidak ditemukan!');
        return redirect()->to(site_url('view_santri'));
    }
}
    
    public function viewFile($fileName)
    {
        $filePath = WRITEPATH . 'uploads/' . $fileName;

        if (file_exists($filePath)) {
            $fileContent = file_get_contents($filePath);
            $contentType = mime_content_type($filePath);

            $this->response
                ->setStatusCode(200)
                ->setContentType($contentType)
                ->setBody($fileContent);

            return $this->response;
        } else {
            return $this->response->setStatusCode(404)->setBody("File not found");
        }
    }
    public function print_santri()
{
    // Ambil nilai filter dari query string
    $tahun_angkatan = $this->request->getGet('tahun_angkatan');
    $santri_id = $this->request->getGet('santri_id');

    // Bangun query untuk mendapatkan data santri
    $builder = $this->db->table('santri');
    $builder->select('santri.*, sekolah.nama_sekolah as nama_sekolah');
    $builder->join('sekolah', 'santri.id_sekolah = sekolah.id_sekolah');
    
    // Tambahkan filter berdasarkan tahun angkatan jika ada
    if ($tahun_angkatan) {
        $builder->where('YEAR(santri.tanggal_masuk)', $tahun_angkatan);
    }
    
    // Tambahkan filter berdasarkan ID santri jika ada
    if ($santri_id) {
        $builder->where('santri.id_santri', $santri_id); // Ganti user_id dengan id_santri
    }
    
    // Dapatkan hasil query
    $santri = $builder->get()->getResult();

    // Kirim data ke view
    $data = [
        'all_data_santri' => $santri
    ];

    return view('print_santri', $data);
}


    public function __construct() {
        // Inisialisasi model
        $this->santriModel = new SantriModel();
    }

    public function transferToAlumni($id_santri) {
        log_message('info', 'Transfer to alumni requested for santri ID: ' . $id_santri);
    
        if ($this->santriModel->transferToAlumni($id_santri)) {
            session()->setFlashdata('success', 'Santri berhasil dipindahkan ke alumni.');
            log_message('info', 'Santri ID ' . $id_santri . ' berhasil dipindahkan ke alumni.');
        } else {
            session()->setFlashdata('error', 'Gagal memindahkan santri. Silakan coba lagi.');
            log_message('error', 'Gagal memindahkan santri ID: ' . $id_santri);
        }
    
        return redirect()->to(base_url('view_santri'));
    }    
    
}
