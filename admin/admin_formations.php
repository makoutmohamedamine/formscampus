<?php
include "../includes/header_admin.php";
include "../includes/connexion.php";

$formations = $pdo->query("SELECT * FROM formations")->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Gestion des formations</h2>

<div style="display:flex; gap:10px; flex-wrap:wrap;">
  <a class="btn" href="formation_ajouter.php">➕ Ajouter formation</a>
  <a class="btn" href="admin_inscriptions.php">👥 Voir inscriptions</a>
  <a class="btn danger" href="../logout.php">🚪 Déconnexion</a>
</div>

<table>
  <tr>
    <th>ID</th>
    <th>Titre</th>
    <th>Catégorie</th>
    <th>Durée</th>
    <th>Prix</th>
    <th>Actions</th>
  </tr>

  <?php foreach($formations as $f): ?>
  <tr>
    <td><?= $f['id'] ?></td>
    <td><?= htmlspecialchars($f['titre']) ?></td>
    <td><?= htmlspecialchars($f['categorie']) ?></td>
    <td><?= htmlspecialchars($f['duree']) ?></td>
    <td><?= htmlspecialchars($f['prix']) ?> DH</td>
    <td style="display:flex; gap:8px; justify-content:center;">
      <a class="btn" href="formation_modifier.php?id=<?= $f['id'] ?>">✏ Modifier</a>
      <a class="btn danger" href="formation_supprimer.php?id=<?= $f['id'] ?>" onclick="return confirm('Supprimer ?')">🗑 Supprimer</a>
    </td>
  </tr>
  <?php endforeach; ?>
</table>

<?php include "../includes/footer_admin.php"; ?>

 