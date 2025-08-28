<?php
session_start();
include 'koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = md5($_POST['password']);

    $query = "SELECT * FROM users WHERE username='$username' AND password='$password'";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
        $_SESSION['username'] = $row['username'];
        $_SESSION['role'] = $row['role'];
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Login - Keuangan Lele</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
<style>
    * { box-sizing: border-box; margin:0; padding:0; font-family: 'Inter', sans-serif; }

    body {
        height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        background: linear-gradient(135deg, #00c6ff, #0072ff);
    }

    .login-card {
        width: 100%;
        max-width: 400px;
        padding: 40px 30px;
        border-radius: 20px;
        background: rgba(255, 255, 255, 0.15);
        backdrop-filter: blur(15px);
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        position: relative;
        overflow: hidden;
        transition: transform 0.3s;
    }

    .login-card:hover {
        transform: translateY(-5px);
    }

    .login-logo {
        width: 80px;
        display: block;
        margin: 0 auto 15px;
    }

    h2 {
        text-align: center;
        margin-bottom: 25px;
        color: #fff;
        font-weight: 600;
        position: relative;
        text-shadow: 0 2px 8px rgba(0,0,0,0.2);
    }

    form { position: relative; }

    .input-group {
        position: relative;
        margin-bottom: 20px;
    }

    .input-group input {
        width: 100%;
        padding: 12px 40px 12px 12px;
        border-radius: 12px;
        border: none;
        outline: none;
        background: rgba(255,255,255,0.2);
        color: #fff;
        font-size: 14px;
        transition: 0.3s;
        backdrop-filter: blur(5px);
    }

    .input-group input::placeholder {
        color: rgba(255,255,255,0.7);
    }

    .input-group input:focus {
        background: rgba(255,255,255,0.3);
        box-shadow: 0 0 10px rgba(255,255,255,0.5);
    }

    .input-group i {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #fff;
        cursor: pointer;
    }

    button {
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: 12px;
        background: #0072ff;
        color: #fff;
        font-size: 16px;
        font-weight: 600;
        cursor: pointer;
        transition: 0.3s;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }

    button:hover {
        background: #005dc1;
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(0,0,0,0.3);
    }

    p.error {
        color: #ff4d4d;
        font-size: 14px;
        margin-bottom: 15px;
        text-align: center;
    }

    .show-pass {
        position: absolute;
        right: 12px;
        top: 50%;
        transform: translateY(-50%);
        color: #fff;
        cursor: pointer;
    }

    @media (max-width: 500px) {
        .login-card {
            padding: 30px 20px;
        }
    }
</style>
</head>
<body>
    <div class="login-card">
        <img src="lelel.png" alt="Logo" class="login-logo">
        <h2>Login Keuangan Lele</h2>
        <?php if (!empty($error)) echo "<p class='error'>$error</p>"; ?>
        <form method="POST">
            <div class="input-group">
                <input type="text" name="username" placeholder="Username" required>
                <i class="fas fa-user"></i>
            </div>
            <div class="input-group">
                <input type="password" name="password" placeholder="Password" id="password" required>
                <i class="fas fa-eye show-pass" onclick="togglePassword()"></i>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>

    <script>
        function togglePassword() {
            const passField = document.getElementById('password');
            const icon = document.querySelector('.show-pass');
            if (passField.type === 'password') {
                passField.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passField.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }
    </script>
</body>
</html>
