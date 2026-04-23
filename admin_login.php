<?php
require_once 'config.php';

// Redirect if already logged in
if (isAdmin()) {
    header('Location: admin.php');
    exit;
}

 $error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Please fill in all fields.';
    } else {
        $result = loginAdmin($pdo, $email, $password);
        if ($result === true) {
            header('Location: admin.php');
            exit;
        } else {
            $error = $result;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Footcap</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script type="module" src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@7.1.0/dist/ionicons/ionicons.js"></script>
    <style>
        *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Poppins', sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            background: #1c1c1e;
            padding: 20px;
        }
        .login-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px 35px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .login-logo {
            text-align: center;
            margin-bottom: 30px;
        }
        .login-logo img {
            height: 36px;
            margin: 0 auto 8px;
        }
        .login-logo p {
            font-size: 0.8rem;
            color: #999;
        }
        .login-card h2 {
            font-size: 1.4rem;
            font-weight: 700;
            color: #1c1c1e;
            margin-bottom: 6px;
        }
        .login-card .subtitle {
            font-size: 0.85rem;
            color: #888;
            margin-bottom: 28px;
        }
        .form-group {
            margin-bottom: 18px;
        }
        .form-group label {
            display: block;
            font-size: 0.82rem;
            font-weight: 600;
            color: #444;
            margin-bottom: 6px;
        }
        .input-wrap {
            position: relative;
        }
        .input-wrap ion-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            font-size: 1.1rem;
            color: #bbb;
        }
        .input-wrap input {
            width: 100%;
            padding: 12px 14px 12px 42px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 0.9rem;
            font-family: 'Poppins', sans-serif;
            color: #333;
            transition: border-color 0.3s;
        }
        .input-wrap input:focus {
            border-color: #ff6b35;
        }
        .btn-login {
            width: 100%;
            padding: 13px;
            background: #ff6b35;
            color: #fff;
            border: none;
            border-radius: 10px;
            font-size: 0.95rem;
            font-weight: 600;
            font-family: 'Poppins', sans-serif;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 6px;
        }
        .btn-login:hover {
            background: #e55a28;
            transform: translateY(-1px);
            box-shadow: 0 5px 20px rgba(255,107,53,0.3);
        }
        .error-msg {
            background: #fde8e8;
            color: #e74c3c;
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 0.82rem;
            margin-bottom: 18px;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .back-link {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 0.82rem;
            color: #999;
        }
        .back-link:hover { color: #ff6b35; }
    </style>
</head>
<body>
    <div class="login-card">
        <div class="login-logo">
            <img src="https://picsum.photos/seed/footcap-logo/160/44.jpg" alt="Footcap logo">
            <p>Admin Panel</p>
        </div>

        <h2>Welcome Back</h2>
        <p class="subtitle">Sign in to manage your store</p>

        <?php if ($error): ?>
            <div class="error-msg">
                <ion-icon name="alert-circle-outline"></ion-icon>
                <?= e($error) ?>
            </div>
        <?php endif; ?>

        <form method="POST" action="">
            <div class="form-group">
                <label for="email">Email Address</label>
                <div class="input-wrap">
                    <ion-icon name="mail-outline"></ion-icon>
                    <input type="email" id="email" name="email"
                           placeholder="admin@footcap.com" required
                           value="<?= e($_POST['email'] ?? '') ?>">
                </div>
            </div>

            <div class="form-group">
                <label for="password">Password</label>
                <div class="input-wrap">
                    <ion-icon name="lock-closed-outline"></ion-icon>
                    <input type="password" id="password" name="password"
                           placeholder="Enter password" required>
                </div>
            </div>

            <button type="submit" class="btn-login">Sign In</button>
        </form>

        <a href="index.php" class="back-link">
            <ion-icon name="arrow-back-outline"></ion-icon> Back to Store
        </a>
    </div>
</body>
</html>