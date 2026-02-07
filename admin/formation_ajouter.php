<?php
include "../includes/header_admin.php";
include "../includes/connexion.php";

if(isset($_POST['titre'])) {
  $stmt = $pdo->prepare("INSERT INTO formations(titre,categorie,description,duree,prix) VALUES(?,?,?,?,?)");
  $stmt->execute([
    $_POST['titre'],
    $_POST['categorie'],
    $_POST['description'],
    $_POST['duree'],
    $_POST['prix']
  ]);

  header("Location: admin_formations.php");
  exit;
}
?>

<h2>Ajouter une formation</h2>

<form method="POST">
  <label>Titre :</label>
  <input type="text" name="titre" required>

  <label>Catégorie :</label>
  <input type="text" name="categorie" required>

  <label>Description :</label>
  <textarea name="description" required></textarea>

  <label>Durée :</label>
  <input type="text" name="duree" required>

  <label>Prix :</label>
  <input type="number" step="0.01" name="prix" required>

  <button class="btn" type="submit">Ajouter</button>
  <a class="btn danger" href="admin_formations.php">⬅ Retour</a>
</form>

<?php include "../includes/footer_admin.php"; ?>
