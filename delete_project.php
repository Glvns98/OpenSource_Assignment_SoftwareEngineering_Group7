<?php
require 'db.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $project_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];
    
    // Delete only if the project belongs to the logged in user
    $stmt = $pdo->prepare("DELETE FROM projects WHERE id = ? AND user_id = ?");
    $stmt->execute([$project_id, $user_id]);
}

header("Location: index.php");
exit;
?>
