<?php 
include_once 'functions.php'; 
if (isLoggedIn()) header('Location: index.php');

$msg = '';
$error = '';
if (isset($_POST['register'])) {
    if (register($_POST['username'], $_POST['password'], $_POST['full_name'], $_POST['role'])) {
        header('Location: login.php?msg=register_success');
        exit;
    } else {
        $error = 'Username sudah digunakan!';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pengguna | E-Library Nasional</title>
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
        .register-card {
            background: white;
            padding: 3.5rem;
            border-radius: 16px;
            width: 480px;
            border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.05);
            text-align: center;
        }
        .register-logo {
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
        .form-group { text-align: left; margin-bottom: 1.25rem; }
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
        .btn-register {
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
        .btn-register:hover { background: var(--primary-dark); transform: translateY(-1px); }
        .success-msg { color: #22c55e; margin-bottom: 1.5rem; font-size: 0.85rem; font-weight: 500; }
        .error-msg { color: #ef4444; margin-bottom: 1.5rem; font-size: 0.85rem; font-weight: 500; }
    </style>
</head>
<body>
    <div class="register-card">
        <a href="index.php" class="register-logo">
            <i class="fas fa-robot"></i> E-Perpus SMKS SITI BANUN
        </a>
        <h2 style="margin-bottom: 0.5rem; font-size: 1.5rem; font-weight: 700;">Daftar Pengguna</h2>
        <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 2rem;">Silakan lengkapi data diri Anda</p>
        
        <?php if($msg): ?>
            <div class="success-msg"><?php echo $msg; ?></div>
        <?php endif; ?>
        <?php if($error): ?>
            <div class="error-msg"><?php echo $error; ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group">
                <label>Nama Lengkap</label>
                <input type="text" name="full_name" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-group" style="margin-bottom: 2rem;">
                <label>Daftar sebagai</label>
                <select name="role" class="form-control" required>
                    <option value="member">Member (Anggota)</option>
                    <option value="admin">Admin (Petugas)</option>
                </select>
            </div>
            <button type="submit" name="register" class="btn-register">Daftar Sekarang</button>
        </form>
        
        <p style="margin-top: 2rem; color: var(--text-muted); font-size: 0.9rem;">
            Sudah punya akun? <a href="login.php" style="color: var(--primary); text-decoration: none; font-weight: 700;">Login di sini</a>
        </p>
    </div>
</body>
</html>
