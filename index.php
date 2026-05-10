<?php
require 'config.php';

if (isset($_SESSION['user_id'])) {
    header("Location: todo.php");
    exit;
}

header("Location: login.php");
exit;