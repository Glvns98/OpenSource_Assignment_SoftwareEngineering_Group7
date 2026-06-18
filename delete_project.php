<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['id'])) {
    if (!isset($_POST['csrf_token']) || hash_equals($_SESSION['csrf_token'], $_POST['csrf_token']) === false) {
        die("CSRF token validation failed.");
    }

    $project_id = $_POST['id'];
    $user_id = $_SESSION['user_id'];
    
    // Delete only if the project belongs to the logged in user
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    $stmt->execute([$project_id, $user_id]);
}

header("Location: index.php");
exit;
?>
