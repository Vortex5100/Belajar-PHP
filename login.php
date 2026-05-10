<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: todo.php");
    exit;
}

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare("SELECT * FROM users WHERE username = ?");
    $stmt->execute([$username]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        header("Location: todo.php");
        exit;
    } else {
        $error = "Username atau password salah.";
    }
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login To Do List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="header">
        <img src="foto.jpg" alt="Foto" class="photo">
        <div>
            <h1>Nama: Ignatius Farrel Aditya Pratama</h1>
            <p>NIM: 245314037</p>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h2>Login</h2>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <form method="post">
                <label>User Name :</label>
                <input type="text" name="username" required>

                <label>Password :</label>
                <input type="password" name="password" required>

                <button type="login">Login</button>
            </form>

            <p style="margin-top: 15px;">
                Belum punya akun? <a href="register.php">Daftar di sini</a>
            </p>
        </div>
    </main>
</body>

</html>