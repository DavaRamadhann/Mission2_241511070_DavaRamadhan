<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        $data = [
            'title' => 'Home',
            'content' => 'Welcome to the Home Page!'
        ];

        return view('template', $data);
    }
}
