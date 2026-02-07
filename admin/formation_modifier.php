<?php
include "../includes/header_admin.php";
include "../includes/connexion.php";

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM formations WHERE id=?");
$stmt->execute([$id]);
$f = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$f) die("Formation introuvable");

// UPDATE
if(isset($_POST['titre'])) {
  $stmt = $pdo->prepare("UPDATE formations 
                         SET titre=?, categorie=?, description=?, duree=?, prix=? 
                         WHERE id=?");
  $stmt->execute([
    $_POST['titre'],
    $_POST['categorie'],
    $_POST['description'],
    $_POST['duree'],
    $_POST['prix'],
    $id
  ]);

  header("Location: admin_formations.php");
  exit;
}
?>

<h2>Modifier formation</h2>

<form method="POST">
  <label>Titre :</label>
  <input type="text" name="titre" value="<?= htmlspecialchars($f['titre']) ?>" required>

  <label>Catégorie :</label>
  <input type="text" name="categorie" value="<?= htmlspecialchars($f['categorie']) ?>" required>

  <label>Description :</label>
  <textarea name="description" required><?= htmlspecialchars($f['description']) ?></textarea>

  <label>Durée :</label>
  <input type="text" name="duree" value="<?= htmlspecialchars($f['duree']) ?>" required>

  <label>Prix :</label>
  <input type="number" step="0.01" name="prix" value="<?= htmlspecialchars($f['prix']) ?>" required>

  <button class="btn" type="submit">Enregistrer</button>
  <a class="btn danger" href="admin_formations.php">⬅ Retour</a>
</form>

<?php include "../includes/footer_admin.php"; ?>
