<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use App\Models\alumnimodel;

class laporan_alumni extends Controller {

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

        $selectedYear = $this->request->getGet('tahun')?? '';

        $isAdmin = true; 

        return view('view_laporan_alumni', [
            'all_data_alumni' => $alumni, 
            'all_data_alumni' => $all_data_alumni,
            'years' => $years,
            'electedYear' => $selectedYear,
            'isAdmin' => $isAdmin,
        ]);
    }

    public function index_user()
    {
        $all_data_alumni = $this->alumnimodel->findAll();

        $years = $this->alumnimodel->getAllYears();

        $isAdmin = false; 

        $fileName = '';

        return view('user/view_laporan_alumni2', [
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
            $view = 'view_laporan_alumni'; 
        } else {
            if (!empty($tahun)) {
                $data['data_alumni'] = $this->alumnimodel->getDataFilteredByTahun($tahun);
            } else {
                $data['data_alumni'] = $this->alumnimodel->getAllData();
            }
            $view = 'user/view_laporan_alumni2'; 
        }

        return view($view, $data);
    }


    public function viewFile($fileName)
    {
        $filePath = WRITEPATH. 'uploads/'. $fileName;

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