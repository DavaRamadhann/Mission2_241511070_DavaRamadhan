<?php

namespace app\Controllers;

use app\Models\MahasiswaModel; // Impor model

class Mahasiswa extends BaseController
{
    public function display()
    {
        // Inisialisasi model
        $model = new MahasiswaModel();

        // Ambil data mahasiswa dari model
        $data['mahasiswa'] = $model->getMahasiswa();

        // Tampilkan view dengan data
        return view('Mahasiswa/DisplayMahasiswa', $data);
    }
}