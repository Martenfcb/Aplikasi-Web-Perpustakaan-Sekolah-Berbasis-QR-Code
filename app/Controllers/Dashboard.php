<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;
use App\Models\BukuModel;
use App\Models\PeminjamanModel;

class Dashboard extends BaseController
{
    
    public function index()
    {
        $role = session()->get('role');
        return view('dashboard/index', ['role' => $role]);
    }
}
