<?php

namespace App\Controllers;

use App\Models\santrimodel;
use App\Models\alumnimodel;
use CodeIgniter\Controller;

class Dashboard extends BaseController
{
    public function index()
    {
        $santrimodel = new santrimodel();
        $data['total_santri'] = $santrimodel->getTotalsantri();

        $alumnimodel = new alumnimodel();
        $data['total_alumni'] = $alumnimodel->getTotalalumni();

        return view('dashboard', $data);
    }

    public function index_santri()
    {
        $santrimodel = new santrimodel();
        $data['total_santri'] = $santrimodel->getTotalsantri();

        $alumnimodel = new alumnimodel();
        $data['total_alumni'] = $alumnimodel->getTotalalumni();

        return view('dashboard_santri', $data);
    }
}