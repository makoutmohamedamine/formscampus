<?php
include "includes/header.php";
include "includes/connexion.php";

if(!isset($_GET['id'])) {
  header("Location: formations.php");
  exit;
}

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("SELECT * FROM formations WHERE id = ?");
$stmt->execute([$id]);
$f = $stmt->fetch(PDO::FETCH_ASSOC);

if(!$f){
  echo "<p>Formation introuvable</p>";
  include "includes/footer.php";
  exit;
}

/* Choisir une image selon le titre */
$img = "hero.jpg";
if(stripos($f['titre'], "web") !== false) $img = "dev.jpeg";
if(stripos($f['titre'], "marketing") !== false) $img = "market.jpeg";
if(stripos($f['titre'], "anglais") !== false) $img = "anglais.jpeg";
?>

<div class="detail-container">

  <div class="detail-card">
    <img class="detail-img" src="assets/images/<?= $img ?>" alt="Formation">

    <div class="detail-content">
      <h2><?= htmlspecialchars($f['titre']) ?></h2>

      <p><b>Catégorie :</b> <?= htmlspecialchars($f['categorie']) ?></p>
      <p><b>Durée :</b> <?= htmlspecialchars($f['duree']) ?></p>
      <p><b>Prix :</b> <?= htmlspecialchars($f['prix']) ?> DH</p>

      <h3>Description</h3>
      <p class="detail-desc"><?= nl2br(htmlspecialchars($f['description'])) ?></p>

      <div class="detail-actions">
        <a class="btn" href="inscription.php?id=<?= $f['id'] ?>">✅ S'inscrire</a>
        <a class="btn danger" href="formations.php">⬅ Retour</a>
      </div>
    </div>
  </div>

</div>

<?php include "includes/footer.php"; ?>
