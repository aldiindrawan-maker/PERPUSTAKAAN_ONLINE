<?php 
include_once 'functions.php'; 
if (isLoggedIn()) header('Location: index.php');

$error = '';
if (isset($_POST['login'])) {
    if (login($_POST['username'], $_POST['password'])) {
        if (isAdmin()) {
            header('Location: admin.php');
        } else {
            header('Location: member.php');
        }
        exit;
    } else {
        $error = 'Username atau password salah!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | E-Library Nasional</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #0061FF;
            --primary-dark: #004ecc;
            --bg-body: #F8FAFC;
            --text-muted: #64748b;
        }
        body {
            background-color: var(--bg-body);
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            margin: 0;
            color: #1e293b;
        }
        .login-card {
            background: white;
            padding: 3.5rem;
            border-radius: 16px;
            width: 420px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .login-logo {
            color: var(--primary);
            font-size: 1.6rem;
            font-weight: 800;
            margin-bottom: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.75rem;
            text-decoration: none;
        }
        .form-group { text-align: left; margin-bottom: 1.5rem; }
        .form-group label { display: block; margin-bottom: 0.5rem; font-weight: 600; font-size: 0.85rem; color: #475569; }
        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 0.95rem;
            transition: 0.2s;
            outline: none;
        }
        .form-control:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(0, 97, 255, 0.1); }
        .btn-login {
            width: 100%;
            padding: 0.9rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 1rem;
            transition: 0.2s;
        }
        .btn-login:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .error-msg { color: #ef4444; margin-bottom: 1.5rem; font-size: 0.85rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="login-card">
        <a href="index.php" class="login-logo">
            <i class="fas fa-robot"></i> E-Perpus SMKS SITI BANUN
        </a>
        <h2 style="margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700;">Selamat Datang</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2.5rem;">Silakan masuk ke portal sistem</p>
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="login.php" method="POST">
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required autocomplete="off">
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="new-password">
            </div>
            <button type="submit" name="login" class="btn-login">Masuk Sekarang</button>
        </form>
        
        <p style="margin-top: 2rem; color: var(--text-muted); font-size: 0.9rem;">
            Belum punya akun? <a href="register.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Daftar di sini</a>
        </p>
        <div style="margin-top: 1.5rem; border-top: 1px solid rgba(255,255,255,0.1); padding-top: 1.5rem;">
            <a href="index.php" style="color: white; text-decoration: none; font-size: 0.9rem; opacity: 0.7; transition: 0.3s;" onmouseover="this.style.opacity=1" onmouseout="this.style.opacity=0.7">
                <i class="fas fa-arrow-left"></i> Kembali ke Menu Utama
            </a>
        </div>
    </div>
</body>
</html>
