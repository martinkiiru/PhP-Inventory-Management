<?php
session_start();

if (!isset($_SESSION['user'])) {
    header("Location: login.php");
    exit();
}

include('../config/db.php');

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("Error: No asset ID provided");
}

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM assets WHERE id = ?");
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    header("Location: view_assets.php");
    exit();
} else {
    die("Error deleting asset: " . $conn->error);
}
?>
