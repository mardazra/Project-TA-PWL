<?php

namespace App\Controllers;

class Explore extends BaseController
{
    public function index()
    {
        // View ini untuk pengunjung umum (Tanpa Login)
        return view('explore_page');
    }
}