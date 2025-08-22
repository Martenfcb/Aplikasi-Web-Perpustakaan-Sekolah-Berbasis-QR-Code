<?php

namespace App\Controllers;

use App\Models\PeminjamanModel;

class Riwayat extends BaseController
{
    public function index()
    {
        $userId = session('id');
        $model = new PeminjamanModel();

        $data['riwayat'] = $model->getRiwayatByUser($userId);

        return view('riwayat/index', $data);
    }
}
