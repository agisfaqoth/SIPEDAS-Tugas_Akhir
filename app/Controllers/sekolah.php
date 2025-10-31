<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\sekolahmodel;

class sekolah extends Controller {

    protected $sekolahmodel;

  
    public function initController(\CodeIgniter\HTTP\RequestInterface $request, \CodeIgniter\HTTP\ResponseInterface $response, \Psr\Log\LoggerInterface $logger) {
        parent::initController($request, $response, $logger);
        $this->db = db_connect(); // Load the database connection
        $this->sekolahmodel = new sekolahmodel();
    }
    public function index() {
        $builder = $this->db->table('sekolah');
        $sekolah = $builder->get()->getResult();
    
        $all_data_sekolah = $this->sekolahmodel->findAll();
        
    
    
        $isAdmin = true; 
    
        return view('view_sekolah', [
            'all_data_sekolah' => $sekolah, // Note: I changed this line

            'isAdmin' => $isAdmin,
        ]);
    }



    public function index_user()
    {
        $all_data_sekolah = $this->sekolahmodel->findAll();

        
        $isAdmin = false; 

        $fileName = '';

        return view('user/view_sekolah2', [
            'fileName' => $fileName,
            'isAdmin' => $isAdmin, 
        ]);
    }

    public function filter()
    {
        $tahun = $this->request->getPost('tahun');
        $isAdmin = $this->session->get('role') === 'admin';

        if ($isAdmin) {
            $data['data_sekolah'] = $this->sekolahmodel->getAllData();
            $view = 'view_sekolah'; 
        } else {
            if (!empty($tahun)) {
                $data['data_sekolah'] = $this->sekolahmodel->getDataFilteredByTahun($tahun);
            } else {
                $data['data_sekolah'] = $this->sekolahmodel->getAllData();
            }
            $view = 'user/view_sekolah2'; 
        }

        return view($view, $data);
    }

    public function add_sekolah() {
        $level = session()->get('level'); 
        return view('add_sekolah', ['level' => $level]); // Pass the sekolah data to the view
    }

    public function proses_add_sekolah() {
        $postData = $this->request->getPost();
    
        try {
            $this->sekolahmodel->insert($postData);
            session()->setFlashdata('success', 'Data berhasil ditambahkan!');
            return redirect()->to(site_url('view_sekolah'));
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menambahkan data: '. $e->getMessage());
            return redirect()->to(site_url('view_sekolah'));
        }
    }


    public function edit_sekolah($id_sekolah)
{
    $sekolah = $this->sekolahmodel->find($id_sekolah);


    return view('edit_sekolah', [
        'sekolah' => $sekolah,
        'sekolah' => $sekolah,
    ]);
}

public function proses_edit_sekolah()
{
    $postData = $this->request->getPost();
    $id_sekolah = $postData['id_sekolah'];

    $sekolah = $this->sekolahmodel->find($id_sekolah);

  
    $data = [
        'nama_sekolah' => $postData['nama_sekolah'],
        'npsn' => $postData['npsn'],
        'alamat_sekolah' => $postData['alamat_sekolah'],
        'jenjang_pendidikan' => $postData['jenjang_pendidikan'],
    ];

    try {
        $this->sekolahmodel->update($id_sekolah, $data);
        session()->setFlashdata('success', 'Data Sekolah berhasil diupdate!');
        return redirect()->to(site_url('view_sekolah'));
    } catch (\Exception $e) {
        session()->setFlashdata('error', 'Gagal mengupdate data: '. $e->getMessage());
        return redirect()->to(site_url('view_sekolah'));
    }
}



public function delete_sekolah($id_sekolah)
{
    $sekolah = $this->sekolahmodel->find($id_sekolah);
    if ($sekolah) {
       
        $this->sekolahmodel->delete($id_sekolah);
        session()->setFlashdata('success', 'Data Sekolah berhasil dihapus!');
        return redirect()->to(site_url('view_sekolah'));
    } else {
        session()->setFlashdata('error', 'Data Sekolah tidak ditemukan!');
        return redirect()->to(site_url('view_sekolah'));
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
}
