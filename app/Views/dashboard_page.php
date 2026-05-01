<!DOCTYPE html>
<html lang="id">
<head>
    <title>Dashboard | Lokaliner</title>
    <style>
        /* Tema Warna Lokaliner */
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
            padding: 50px; 
            background: #fdf2e9; /* Warna Beige */
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }
        .container { 
            background: white; 
            padding: 40px; 
            border-radius: 15px; 
            box-shadow: 0 10px 25px rgba(211, 84, 0, 0.1); 
            max-width: 600px;
            width: 100%;
            border-top: 10px solid #e67e22; /* Aksen Orange */
        }
        h1 { color: #d35400; margin-top: 0; }
        .role-tag {
            background: #fae5d3;
            color: #d35400;
            padding: 5px 15px;
            border-radius: 20px;
            font-weight: bold;
            font-size: 0.9rem;
        }
        .menu-section {
            margin: 25px 0;
            padding: 20px;
            background: #fff9f4;
            border-radius: 10px;
            border: 1px solid #fae5d3;
        }
        h3 { color: #a04000; margin-top: 0; }
        ul { padding-left: 20px; color: #5d4037; }
        ul li { margin-bottom: 10px; }
        
        .btn-logout { 
            display: inline-block;
            color: white; 
            background: #e74c3c; 
            padding: 12px 25px; 
            text-decoration: none; 
            border-radius: 8px; 
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-logout:hover { background: #c0392b; transform: scale(1.05); }
    </style>
</head>
<body>

    <div class="container">
        <h1>Halo, <?= session()->get('username') ?>! 👋</h1>
        
        <p>Anda masuk sebagai: <span class="role-tag"><?= session()->get('role') ?></span></p>
        
        <hr style="border: 0; border-top: 1px solid #eee;">

        <div class="menu-section">
            <?php if (session()->get('role') == 'Admin') : ?>
                <h3>🛠 Panel Administrator</h3>
                <ul>
                    <li>Kelola Kategori & Tag Kuliner</li>
                    <li>Moderasi Tempat & Review Baru</li>
                    <li>Manajemen User Kontributor</li>
                    <li>Lihat Laporan Statistik</li>
                </ul>
            <?php else : ?>
                <h3>✍️ Panel Kontributor</h3>
                <ul>
                    <li>Submit Tempat Kuliner Baru</li>
                    <li>Update Lokasi (Geocoding Map)</li>
                    <li>Tulis Review & Beri Rating</li>
                    <li>Upload Foto Makanan</li>
                </ul>
            <?php endif; ?>
        </div>

        <a href="<?= base_url('login/logout') ?>" class="btn-logout">Keluar (Logout)</a>
    </div>

</body>
</html>