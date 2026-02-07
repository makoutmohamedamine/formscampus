<?php
include "includes/connexion.php";

if($_SERVER["REQUEST_METHOD"] == "POST") {

  $nom = $_POST['nom'];
  $prenom = $_POST['prenom'];
  $email = $_POST['email'];
  $tel = $_POST['tel'];
  $id_formation = $_POST['id_formation'];
  $commentaire = $_POST['commentaire'];

  $stmt = $pdo->prepare("INSERT INTO inscriptions(nom, prenom, email, tel, id_formation, commentaire)
                         VALUES(?,?,?,?,?,?)");
  $stmt->execute([$nom, $prenom, $email, $tel, $id_formation, $commentaire]);

  header("Location: formations.php");
  exit;
}
?>
