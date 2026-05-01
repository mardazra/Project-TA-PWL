<?php

namespace App\Controllers;

class Login extends BaseController
{
    public function index()
    {
        return view('login_page');
    }

    public function auth()
{
    $session = session();
    $email = $this->request->getPost('email');
    $password = $this->request->getPost('password');

    // Pastikan password benar (misal: 123)
    if ($password == '123') {
        
        // 1. Ambil Nama Depan (sebelum tanda @)
        // Contoh: eyr@admin.com -> eyr
        $namaDepan = explode('@', $email)[0];

        // 2. Cek Domain dan Tentukan Role
        if (str_contains($email, '@admin.com')) {
            $role = 'Admin';
            $namaLengkap = ucfirst($namaDepan) . ' Admin'; // Hasil: Eyr Admin
        } 
        elseif (str_contains($email, '@kontributor.com')) {
            $role = 'Kontributor';
            $namaLengkap = ucfirst($namaDepan) . ' Kontributor'; // Hasil: Eyr Kontributor
        } 
        else {
            $session->setFlashdata('msg', 'Format Email Salah! Gunakan @admin.com atau @kontributor.com');
            return redirect()->to('/login');
        }

        // 3. Simpan ke Session
        $session->set([
            'username'   => $namaLengkap,
            'role'       => $role,
            'isLoggedIn' => true
        ]);

        return redirect()->to('/dashboard');

    } else {
        $session->setFlashdata('msg', 'Password Salah!');
        return redirect()->to('/login');
    }
}

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/');
    }
}