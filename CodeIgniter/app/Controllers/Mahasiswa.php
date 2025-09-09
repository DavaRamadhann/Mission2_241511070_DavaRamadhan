<?php

namespace App\Controllers;

use App\Models\MahasiswaModel;

class Mahasiswa extends BaseController
{
    public function index()
    {
        $model = new MahasiswaModel();
        $data = [
            'mahasiswa' => $model->getMahasiswa(),
            'title'     => 'Daftar Mahasiswa'
        ];
        return view('mahasiswa/index', $data);
    }

    public function detail($nim)
    {
        $model = new MahasiswaModel();
        $data = [
            'mahasiswa' => $model->getMahasiswa($nim),
            'title'     => 'Detail Mahasiswa'
        ];

        // Jika data mahasiswa tidak ditemukan
        if (empty($data['mahasiswa'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Mahasiswa dengan NIM ' . $nim . ' tidak ditemukan.');
        }

        return view('mahasiswa/detail', $data);
    }
}