<!DOCTYPE html>
<html lang="id">
<head>
    <title>Login | Lokaliner</title>
    <style>
        :root {
            --orange-primary: #e67e22;
            --orange-dark: #d35400;
            --beige-light: #fdf2e9;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: var(--beige-light);
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }

        .login-card {
            background: white;
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(211, 84, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        h2 { color: var(--orange-dark); margin-bottom: 10px; }
        p { color: #7f8c8d; font-size: 0.9rem; margin-bottom: 30px; }

        .input-group { text-align: left; margin-bottom: 20px; }
        label { display: block; margin-bottom: 5px; color: var(--orange-dark); font-weight: bold; }
        
        input[type="email"], input[type="password"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #fae5d3;
            border-radius: 10px;
            box-sizing: border-box;
            outline: none;
            transition: 0.3s;
        }

        input:focus { border-color: var(--orange-primary); }

        .btn-login {
            background-color: var(--orange-primary);
            color: white;
            width: 100%;
            padding: 12px;
            border: none;
            border-radius: 10px;
            font-size: 1rem;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-login:hover { background-color: var(--orange-dark); transform: translateY(-2px); }

        .alert {
            background-color: #f8d7da;
            color: #721c24;
            padding: 10px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 0.85rem;
        }

        .back-link { margin-top: 20px; display: block; color: var(--orange-primary); text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="login-card">
    <h2>Login Sistem </h2>
    <p>Gunakan akun @admin.com atau @kontributor.com</p>

    <?php if (session()->getFlashdata('msg')) : ?>
        <div class="alert">
            <?= session()->getFlashdata('msg') ?>
        </div>
    <?php endif; ?>

    <form action="<?= base_url('login/auth') ?>" method="POST">
        <div class="input-group">
            <label>Email</label>
            <input type="email" name="email" placeholder="email" required>
        </div>

        <div class="input-group">
            <label>Password</label>
            <input type="password" name="password" placeholder=" Password" required>
        </div>

        <button type="submit" class="btn-login">Masuk Sekarang</button>
    </form>

    <a href="<?= base_url('/') ?>" class="back-link">← Kembali ke Pilihan Utama</a>
</div>

</body>
</html>