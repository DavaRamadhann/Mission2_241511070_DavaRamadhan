<?php

namespace App\Controllers;

class Berita extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home',
            'content' => ('Berita')
        ];

        return view('template', $data);
    }
}
