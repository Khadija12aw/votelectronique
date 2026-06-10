<?php

require "../connexion.php";

$id_etudiant = $_POST['id_etudiant'];
$id_candidat = $_POST['id_candidat'];

$verif = $pdo->prepare(
"SELECT * FROM votes WHERE id_etudiant=?"
);

$verif->execute([$id_etudiant]);

if($verif->rowCount() > 0){

    echo "
    <h2 style='text-align:center;color:red'>
    Vous avez déjà voté !
    </h2>

    <p style='text-align:center'>
    <a href='../../frontend/index.php'>
    Retour à l'accueil
    </a>
    </p>
    ";

}else{

    $insert = $pdo->prepare(
    "INSERT INTO votes(id_etudiant,id_candidat)
    VALUES(?,?)"
    );

    $insert->execute([
        $id_etudiant,
        $id_candidat
    ]);

    header("Location: ../../frontend/resultats.php");
    exit();
}