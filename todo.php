<?php
require 'config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$userId = $_SESSION['user_id'];

if (isset($_POST['task']) && trim($_POST['task']) !== '') {
    $task = trim($_POST['task']);
    $stmt = $pdo->prepare("INSERT INTO todos (user_id, task) VALUES (?, ?)");
    $stmt->execute([$userId, $task]);
    header("Location: todo.php");
    exit;
}

if (isset($_GET['done'])) {
    $id = (int) $_GET['done'];
    $stmt = $pdo->prepare("UPDATE todos SET is_done = 1 WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    header("Location: todo.php");
    exit;
}

if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM todos WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $userId]);
    header("Location: todo.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM todos WHERE user_id = ? ORDER BY id DESC");
$stmt->execute([$userId]);
$todos = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>To Do List</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <header class="header">
        <img src="foto.jpg" alt="Foto" class="photo">
        <div>
            <h1>Nama: Ignatius Farrel Aditya Pratama</h1>
            <p>NIM: 245314037</p>
        </div>
        <div class="logout-area">
            <span>Halo, <b><?= htmlspecialchars($_SESSION['username']) ?></b></span>
            <a class="logout-btn" href="logout.php">Logout</a>
        </div>
    </header>

    <main class="container">
        <div class="card">
            <h2>To Do List</h2>

            <form method="post" class="todo-form">
                <input type="text" name="task" placeholder="Teks to do" required>
                <button type="submit">Tambah</button>
            </form>

            <div class="todo-list">
                <?php if (empty($todos)): ?>
                    <p class="empty">Belum ada data to do.</p>
                <?php endif; ?>

                <?php foreach ($todos as $todo): ?>
                    <div class="todo-item <?= $todo['is_done'] ? 'done' : '' ?>">
                        <span class="todo-text"><?= htmlspecialchars($todo['task']) ?></span>
                        <div class="actions">
                            <?php if ($todo['is_done']): ?>
                                <span class="btn done-btn disabled">Selesai</span>
                            <?php else: ?>
                                <a href="todo.php?done=<?= $todo['id'] ?>" class="btn done-btn">Selesai</a>
                            <?php endif; ?>
                            <a href="todo.php?delete=<?= $todo['id'] ?>" class="btn delete-btn" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </main>
</body>

</html>