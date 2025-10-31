<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\alumnimodel;

class alumni extends Controller {

    protected $alumnimodel;

    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger) {
        parent::initController($request, $response, $logger);
        $this->db = db_connect(); // Load the database connection
        $this->alumnimodel = new alumnimodel();
    }

    public function index() {
        $builder = $this->db->table('alumni');
        $alumni = $builder->get()->getResult();

        $all_data_alumni = $this->alumnimodel->findAll();

        $years = $this->alumnimodel->getAllYears();

        $selectedYear = $this->request->getGet('angkatan')?? '';

        $isAdmin = true; 

        return view('view_alumni', [
            'all_data_alumni' => $alumni, 
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function index_alumni()
    {
        $all_data_alumni = $this->alumnimodel->findAll();

        $years = $this->alumnimodel->getAllYears();

        $isAdmin = false; 

        $fileName = '';

        return view('view_alumni1', [
            'fileName' => $fileName,
            'all_data_alumni' => $all_data_alumni,
            'years' => $years,
            'isAdmin' => $isAdmin, 
        ]);
    }
    public function index_alumni1()
    {
        $all_data_alumni = $this->alumnimodel->findAll();

        $years = $this->alumnimodel->getAllYears();

        $isAdmin = false; 

        $fileName = '';

        return view('view_alumni2', [
            'fileName' => $fileName,
            'all_data_alumni' => $all_data_alumni,
            'years' => $years,
            'isAdmin' => $isAdmin, 
        ]);
    }

    public function filter()
    {
        $tahun = $this->request->getPost('tahun');
        $isAdmin = $this->session->get('role') === 'admin';

        if ($isAdmin) {
            $data['data_alumni'] = $this->alumnimodel->getAllData();
            $view = 'view_alumni'; 
        } else {
            if (!empty($tahun)) {
                $data['data_alumni'] = $this->alumnimodel->getDataFilteredByTahun($tahun);
            } else {
                $data['data_alumni'] = $this->alumnimodel->getAllData();
            }
            $view = 'user/view_alumni2'; 
        }

        return view($view, $data);
    }

    public function add_alumni() {
        $level = session()->get('level'); 
        return view('add_alumni', ['level' => $level]); 
    }

    public function proses_add_alumni()
    {
        $postData = $this->request->getPost();
    
        // Cek apakah alumni dengan nama yang sama sudah ada
        if ($this->alumnimodel->isAlumniExists($postData['nama'])) {
            session()->setFlashdata('error', 'Nama ' . $postData['nama'] . ' sudah ada. Silakan masukkan nama lain.');
            return redirect()->to(site_url('view_alumni'));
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
                    return redirect()->to(site_url('view_alumni'));
                }
            }
        }
    
        try {
            $this->alumnimodel->insert($postData);
            session()->setFlashdata('success', 'Data berhasil ditambahkan!');
            return redirect()->to(site_url('view_alumni'));
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambahkan data: ' . $e->getMessage());
            return redirect()->to(site_url('view_alumni'));
        }
    }
    

    public function add_alumni1() {
        $level = session()->get('level'); 
        return view('add_alumni1', ['level' => $level]); 
    }

    public function proses_add_alumni1()
    {
        $postData = $this->request->getPost();
    
        $files_to_upload = [
            'file_kk' => 'File KK',
            'file_ktp1' => 'File KTP 1',
            'file_ktp2' => 'File KTP 2',
        ];
    
        foreach ($files_to_upload as $field => $label) {
            if ($file = $this->request->getFile($field)) {
                if ($file->isValid()) {
                    $newName = $file->getRandomName();
                    $file->move(WRITEPATH. 'uploads', $newName);
                    $postData[$field] = $newName;
                } else {
                    session()->setFlashdata('error', 'File '.$label.' is not valid');
                    return redirect()->to(site_url('view_alumni1'));
                }
            }
        }
    
        try {
            $this->alumnimodel->insert($postData);
            session()->setFlashdata('success', 'Data berhasil ditambahkan!');
            return redirect()->to(site_url('view_alumni1'));
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambahkan data: '. $e->getMessage());
            return redirect()->to(site_url('view_alumni1'));
        }
    }

    public function edit_alumni($id_alumni)
    {
        $alumni = $this->alumnimodel->find($id_alumni);

        return view('edit_alumni', [
            'alumni' => $alumni,

        ]);
    }

    public function proses_edit_alumni()
{
    $postData = $this->request->getPost();
    $id_alumni = $postData['id_alumni'];

    $alumni = $this->alumnimodel->find($id_alumni);

  
    $data = [
        'nama' => $postData['nama'],
        'tempat_lahir' => $postData['tempat_lahir'],
        'tanggal_lahir' => $postData['tanggal_lahir'],
        'jk' => $postData['jk'],
        'angkatan' => $postData['angkatan'],
        'nama_ibu' => $postData['nama_ibu'],
        'nama_ayah' => $postData['nama_ayah'],
        'alamat' => $postData['alamat'],
        'no_tlpn' => $postData['no_tlpn'],
    ];

    try {
        $this->alumnimodel->update($id_alumni, $data);
        session()->setFlashdata('success', 'Data alumni berhasil diupdate!');
        return redirect()->to(site_url('view_alumni'));
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal mengupdate data: '. $e->getMessage());
        return redirect()->to(site_url('view_alumni'));
    }
}

public function delete_alumni($id_alumni)
{
    $alumni = $this->alumnimodel->find($id_alumni);
    if ($alumni) {
        $files_to_delete = [
            $alumni->file_kk,
            $alumni->file_ktp1,
            $alumni->file_ktp2,
        ];
        foreach ($files_to_delete as $file) {
            if (!empty($file)) {
                $file_path = WRITEPATH. 'uploads/'. $file;
                if (file_exists($file_path)) {
                    unlink($file_path);
                }
            }
        }
        $this->alumnimodel->delete($id_alumni);
        session()->setFlashdata('success', 'Data alumni berhasil dihapus!');
        return redirect()->to(site_url('view_alumni'));
    } else {
        session()->setFlashdata('error', 'Data alumni tidak ditemukan!');
        return redirect()->to(site_url('view_alumni'));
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
public function print_alumni()
{
    // Ambil parameter dari URL
    $tahun_angkatan = $this->request->getGet('tahun_angkatan');
    $alumni_id = $this->request->getGet('alumni_id');

    // Membuat builder untuk mengambil data alumni
    $builder = $this->db->table('alumni');
    $builder->select('*');

    // Jika tahun angkatan dipilih, tambahkan filter
    if ($tahun_angkatan) {
        $builder->where('angkatan', $tahun_angkatan);
    }

    // Jika ID alumni dipilih, tambahkan filter
    if ($alumni_id) {
        $builder->where('id_alumni', $alumni_id); // Pastikan 'id_alumni' adalah primary key di tabel alumni
    }

    $alumni = $builder->get()->getResult();

    $data = [
        'all_data_alumni' => $alumni,
        'tahun_angkatan' => $this->getTahunAngkatan() // Ambil tahun angkatan untuk dropdown
    ];

    return view('print_alumni', $data);
}

// Fungsi untuk menghasilkan array tahun angkatan
private function getTahunAngkatan()
{
    $tahun_angkatan = [];
    for ($tahun = 1990; $tahun <= 2090; $tahun++) {
        $tahun_angkatan[] = $tahun;
    }
    return $tahun_angkatan;
}


   
    public function viewAlumni() {
        $alumniModel = new AlumniModel();
        $data['all_alumni'] = $alumniModel->findAll();
        return view('alumni_view', $data);
    }
    protected $alumniModel;

    public function __construct()
    {
        $this->alumniModel = new AlumniModel();
    }

    public function transfer_to_alumni()
    {
        $id_santri = $this->request->getPost('id_santri');
        $angkatan = $this->request->getPost('angkatan');

        // Pindahkan data santri ke alumni
        $this->alumniModel->transferToAlumni($id_santri, $angkatan);

        return redirect()->to(base_url('view_santri'))->with('success', 'Santri berhasil dipindahkan ke alumni.');
    }
    
}

