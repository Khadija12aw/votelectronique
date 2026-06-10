<?php
require "../backend/connexion.php";

$sql = "SELECT * FROM candidats";
$stmt = $pdo->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Vote Électronique</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Système de Vote Électronique</h1>
</header>

<div class="container">

    <div class="cards">

        <?php while($candidat = $stmt->fetch()){ ?>

        <div class="card">

            <img src="images/<?php echo $candidat['photo']; ?>">

            <div class="card-content">

                <h3><?php echo $candidat['nom']; ?></h3>

                <p><?php echo $candidat['programme']; ?></p>

                <a class="btn"
                   href="vote.php?id=<?php echo $candidat['id']; ?>">
                    Voter
                </a>

            </div>

        </div>

        <?php } ?>

    </div>

</div>

</body>
</html>