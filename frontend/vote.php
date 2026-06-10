<?php

require "../backend/connexion.php";

$id = $_GET['id'];

$req = $pdo->prepare(
"SELECT * FROM candidats WHERE id=?"
);

$req->execute([$id]);

$candidat = $req->fetch();

?>

<!DOCTYPE html>
<html>
<head>
    <title>Confirmation du vote</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<header>
    <h1>Confirmation du Vote</h1>
</header>

<div class="form-card">

    <img
    src="images/<?php echo $candidat['photo']; ?>"
    width="100%">

    <br><br>

    <h2><?php echo $candidat['nom']; ?></h2>

    <p><?php echo $candidat['programme']; ?></p>

    <form
    action="../backend/api/voter.php"
    method="POST">

        <input
        type="hidden"
        name="id_candidat"
        value="<?php echo $candidat['id']; ?>">

        <label>ID Étudiant</label>

        <input
        type="text"
        name="id_etudiant"
        required>

        <button class="btn" type="submit">
            Confirmer mon vote
        </button>

    </form>

    <br>

    <a class="btn" href="index.php">
        Retour à l'accueil
    </a>

</div>

</body>
</html>