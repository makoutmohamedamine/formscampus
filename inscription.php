<?php
include "includes/header.php";
include "includes/connexion.php";

$stmt = $pdo->query("SELECT id, titre FROM formations");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Formulaire d'inscription</h2>

<form id="formInscription" action="inscription_traitement.php" method="POST">

  <label>Nom :</label>
  <input type="text" name="nom" id="nom">

  <label>Prénom :</label>
  <input type="text" name="prenom" id="prenom">

  <label>Email :</label>
  <input type="email" name="email" id="email">

  <label>Téléphone :</label>
  <input type="text" name="tel" id="tel">

  <label>Choisir une formation :</label>
  <select name="id_formation" id="id_formation">
    <option value="">-- Choisir --</option>
    <?php foreach($formations as $f): ?>
      <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['titre']) ?></option>
    <?php endforeach; ?>
  </select>

  <label>Commentaire / Motivation :</label>
  <textarea name="commentaire" id="commentaire"></textarea>

  <button type="submit">Envoyer</button>
</form>

<script src="assets/js/validation.js"></script>

<?php include "includes/footer.php"; ?>
