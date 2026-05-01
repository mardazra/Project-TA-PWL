<!DOCTYPE html>
<html lang="id">
<head>
    <title>Lokaliner | Selamat Datang</title>
    <style>
        body { margin: 0; font-family: 'Segoe UI', sans-serif; display: flex; height: 100vh; overflow: hidden; }
        
        /* Sisi Kiri: Untuk yang punya Akun */
        .box-auth { 
            flex: 1; background: #fdf2e9; color: #d35400; 
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            transition: 0.5s; text-decoration: none; border-right: 5px solid #fae5d3;
        }
        
        /* Sisi Kanan: Untuk Publik */
        .box-explore { 
            flex: 1; background: #e67e22; color: white; 
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            transition: 0.5s; text-decoration: none;
        }

        .box-auth:hover { flex: 1.2; background: #fae5d3; }
        .box-explore:hover { flex: 1.2; background: #d35400; }

        h1 { font-size: 2.5rem; margin-bottom: 10px; }
        p { font-size: 1.1rem; max-width: 350px; text-align: center; opacity: 0.9; }
        .btn { 
            margin-top: 25px; padding: 12px 35px; border: 2px solid currentColor; 
            color: inherit; text-decoration: none; border-radius: 30px; font-weight: bold;
            text-transform: uppercase; letter-spacing: 1px;
        }
    </style>
</head>
<body>

    <a href="<?= base_url('login') ?>" class="box-auth">
        <h1>LOGIN SISTEM</h1>
        <p>Khusus untuk <b>Admin</b> (Moderasi) dan <b>Kontributor</b> (Tambah Data & Review).</p>
        <div class="btn">Masuk Ke Akun</div>
    </a>

    <a href="<?= base_url('explore') ?>" class="box-explore">
        <h1>JELAJAH KULINER</h1>
        <p>Cari tempat makan, lihat rating, dan cek peta lokasi tanpa perlu login.</p>
        <div class="btn">Mulai Browsing</div>
    </a>

</body>
</html>