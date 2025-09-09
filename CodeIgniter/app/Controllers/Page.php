<?php

namespace App\Controllers;

use App\Models\MahasiswaModel; // Gunakan model yang sudah ada

class Page extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home'
        ];
        echo view('template_v2/header', $data);
        echo view('pages/home');
        echo view('template_v2/footer');
    }

    public function mahasiswa()
    {
        $model = new MahasiswaModel();
        $data = [
            'title'     => 'Daftar Mahasiswa',
            'mahasiswa' => $model->getMahasiswa()
        ];
        echo view('template_v2/header', $data);
        echo view('pages/mahasiswa', $data);
        echo view('template_v2/footer');
    }
}