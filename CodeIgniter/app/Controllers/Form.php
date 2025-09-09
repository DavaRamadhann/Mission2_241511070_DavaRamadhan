<?php

namespace App\Controllers;

class Form extends BaseController
{
    public function index()
    {
        helper(['form']);
        $data = [];
        $data['validation'] = \Config\Services::validation();

        return view('form_validation', $data);
    }

    public function process()
    {
        helper(['form']);
        $rules = [
            'nama' => 'required|min_length[3]',
            'nim'  => 'required|numeric|exact_length[9]',
            'umur' => 'required|numeric|greater_than[16]'
        ];

        if ($this->validate($rules)) {
            // Jika data valid, tampilkan halaman sukses
            return view('form_success');
        } else {
            // Jika tidak valid, kembali ke form dengan pesan error
            $data['validation'] = $this->validator;
            return view('form_validation', $data);
        }
    }
}