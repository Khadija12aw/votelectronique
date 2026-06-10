<?php

require "../connexion.php";

$sql = "
SELECT candidats.nom,
COUNT(votes.id) AS total_votes
FROM candidats
LEFT JOIN votes
ON candidats.id = votes.id_candidat
GROUP BY candidats.id
";

$stmt = $pdo->query($sql);

$resultats = $stmt->fetchAll(PDO::FETCH_ASSOC);

header("Content-Type: application/json");

echo json_encode($resultats);

?>