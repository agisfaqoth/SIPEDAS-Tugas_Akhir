<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\santrimodel;

class  Laporan_santri extends Controller {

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
        
        $selectedYear = $this->request->getGet('tahun')?? '';
    
        $isAdmin = true; 
    
        return view('view_laporan_santri', [
            'all_data_santri' => $santri, // Note: I changed this line
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }



    public function index_user()
    {
        $all_data_santri = $this->santrimodel->findAll();
        
        $years = $this->santrimodel->getAllYears();
        
        $isAdmin = false; 

        $fileName = '';

        return view('user/view_laporan_santri2', [
            'fileName' => $fileName,
            'all_data_santri' => $all_data_santri,
            'years' => $years,
            'isAdmin' => $isAdmin, 
        ]);
    }

    public function filter()
    {
        $tahun = $this->request->getPost('tahun');
        $isAdmin = $this->session->get('role') === 'admin';

        if ($isAdmin) {
            $data['data_santri'] = $this->santrimodel->getAllData();
            $view = 'view_laporan_santri'; 
        } else {
            if (!empty($tahun)) {
                $data['data_santri'] = $this->santrimodel->getDataFilteredByTahun($tahun);
            } else {
                $data['data_santri'] = $this->santrimodel->getAllData();
            }
            $view = 'user/view_laporan_santri2'; 
        }

        return view($view, $data);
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
