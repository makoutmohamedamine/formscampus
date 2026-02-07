<?php
include "includes/header.php";
include "includes/connexion.php";

$stmt = $pdo->query("SELECT * FROM formations");
$formations = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Nos formations</h2>

<div class="grid">
<?php foreach($formations as $f): ?>

  <?php
    $img = "hero.jpg";
    if(stripos($f['titre'], "web") !== false) $img = "dev.jpeg";
    if(stripos($f['titre'], "marketing") !== false) $img = "market.jpeg";
    if(stripos($f['titre'], "anglais") !== false) $img = "anglais.jpeg";
  ?>

  <div class="card">
    <img src="assets/images/<?= $img ?>" alt="Formation">

    <div class="card-content">
      <h3><?= htmlspecialchars($f['titre']) ?></h3>

      <p><b>Catégorie :</b> <?= htmlspecialchars($f['categorie']) ?></p>
      <p><b>Durée :</b> <?= htmlspecialchars($f['duree']) ?></p>
      <p><b>Prix :</b> <?= htmlspecialchars($f['prix']) ?> DH</p>

      <!-- description -->
      <p style="margin-top:10px; color:#555;">
        <?= nl2br(htmlspecialchars(substr($f['description'], 0, 90))) ?>...
      </p>

      <a class="btn" href="formation_detail.php?id=<?= $f['id'] ?>">Voir détails</a>
    </div>
  </div>

<?php endforeach; ?>
</div>

<?php include "includes/footer.php"; ?>
