<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;

class PeminjamanController extends BaseController
{
    public function index()
    {
        $model = new \App\Models\PeminjamanModel();
        $data['peminjaman'] = $model->getpeminjaman();
        return view('peminjaman/index', $data);
    }
}
