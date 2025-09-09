<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Berita',
            'content' => view('berita')
        ];

        return view('template', $data);
    }
}