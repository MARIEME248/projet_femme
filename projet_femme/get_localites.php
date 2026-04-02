<?php
require "config.php";

$id_region = (int)$_GET['id_region'];

$stmt = $conn->prepare("SELECT id, nom FROM localites WHERE id_region = ?");
$stmt->bind_param("i", $id_region);
$stmt->execute();
$result = $stmt->get_result();

while($row = $result->fetch_assoc()){
    echo "<option value='{$row['id']}'>{$row['nom']}</option>";
}
?>
