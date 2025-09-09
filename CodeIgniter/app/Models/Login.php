<?php

namespace App\Controllers;

use App\Models\UserModel;

class Login extends BaseController
{
    public function index()
    {
        helper(['form']);
        return view('login_form');
    }

    public function auth()
    {
        $session = session();
        $model = new UserModel();
        $username = $this->request->getVar('username');
        $password = $this->request->getVar('password');
        $data = $model->where('user_name', $username)->first();
        if ($data) {
            $pass = $data['user_password'];
            // Gunakan password_verify untuk mengecek hash
            if (password_verify($password, $pass)) {
                $ses_data = [
                    'user_id'   => $data['user_id'],
                    'user_name' => $data['user_name'],
                    'logged_in' => TRUE
                ];
                $session->set($ses_data);
                // Arahkan ke halaman mahasiswa setelah login berhasil
                return redirect()->to('/mahasiswa');
            } else {
                $session->setFlashdata('msg', 'Password salah.');
                return redirect()->to('/login');
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan.');
            return redirect()->to('/login');
        }
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}