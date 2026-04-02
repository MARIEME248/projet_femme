<?php
session_start();
require "config.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header("Location: connexion.php");
    exit();
}

$id = intval($_GET['id']);
$type = $_GET['type'];

if ($type === "entrepreneure") {
    $sql = "UPDATE entrepreneures SET statut = 'refuse' WHERE id = $id";
} elseif ($type === "investisseur") {
    $sql = "UPDATE investisseurs SET statut = 'refuse' WHERE id = $id";
}

$conn->query($sql);
header("Location: admin.php");
exit();
?>