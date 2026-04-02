<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    die("Accès interdit");
}

$file = basename($_GET['file']);
$path = "uploads/" . $file;

if (file_exists($path)) {
    header("Content-Type: application/octet-stream");
    readfile($path);
} else {
    echo "Fichier introuvable.";
}
?>