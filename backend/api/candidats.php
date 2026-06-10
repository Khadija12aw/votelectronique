<?php

require "../connexion.php";

$sql = "SELECT * FROM candidats";

$stmt = $pdo->query($sql);

$candidats = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");

echo json_encode($candidats);

?>