<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: todo.php");
    exit;
}

$error = "";
$success = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if ($username === '' || $password === '' || $confirm === '') {
        $error = "Semua field harus diisi.";
    } elseif ($password !== $confirm) {
        $error = "Password tidak sama.";
    } else {

        $stmt = $pdo->prepare("SELECT id FROM users WHERE username = ?");
        $stmt->execute([$username]);

        if ($stmt->fetch()) {
            $error = "Username sudah digunakan.";
        } else {
            $hash = password_hash($password, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users (username, password) VALUES (?, ?)");
            $stmt->execute([$username, $hash]);

            header("Location: login.php");
            exit;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Registrasi</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <header class="header">
        <img src="foto.jpg" class="photo">
        <div>
            <h1>Nama: Ignatius Farrel Aditya Pratama</h1>
            <p>NIM: 245314037</p>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h2>Registrasi</h2>

            <?php if ($error): ?>
                <div class="alert"><?= htmlspecialchars($error) ?></div>
            <?php endif; ?>

            <?php if ($success): ?>
                <div class="alert" style="background:#e1ffe6;color:#0b6b2f;">
                    <?= htmlspecialchars($success) ?>
                </div>
            <?php endif; ?>

            <form method="post">
                <label>Username :</label>
                <input type="text" name="username" required>

                <label>Password :</label>
                <input type="password" name="password" required>

                <label>Konfirmasi Password :</label>
                <input type="password" name="confirm" required>

                <button type="submit">Daftar</button>
            </form>

            <p style="margin-top: 15px;">
                Sudah punya akun? <a href="login.php">Login di sini</a>
            </p>
        </div>
    </main>

</body>

</html>