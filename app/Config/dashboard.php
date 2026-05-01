<?php

namespace App\Controllers;

class Home extends BaseController
{
    public function index()
    {
        // Pastikan ini memanggil file view dashboard yang benar
        return view('dashboard_page'); 
    }
}