<?php

namespace App\Controllers;

class Home extends BaseController
{
    // Ini untuk halaman 2 tombol awal
    public function landing()
    {
        return view('landing_page');
    }

    // Ini untuk halaman setelah sukses login
    public function index()
    {
        // Proteksi sederhana: kalau belum login, tendang balik ke login
        if (!session()->get('isLoggedIn')) {
            return redirect()->to('/login');
        }

        return view('dashboard_page');
    }
}