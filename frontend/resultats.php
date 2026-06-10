<?php

require "../backend/connexion.php";

$sql = "
SELECT candidats.nom,
COUNT(votes.id) AS total_votes
FROM candidats
LEFT JOIN votes
ON candidats.id = votes.id_candidat
GROUP BY candidats.id
";

$stmt = $pdo->query($sql);

?>

<!DOCTYPE html>
<html>
<head>
    <title>Résultats</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Résultats des Élections</h1>
</header>

<br>

<table>

<tr>
    <th>Candidat</th>
    <th>Votes</th>
</tr>

<?php while($row = $stmt->fetch()){ ?>

<tr>
    <td><?php echo $row['nom']; ?></td>
    <td><?php echo $row['total_votes']; ?></td>
</tr>

<?php } ?>

</table>

<div class="back">

    <br>

    <a href="index.php" class="btn">
        Retour à l'accueil
    </a>

</div>

</body>
</html>