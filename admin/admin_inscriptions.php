<?php
include "../includes/header_admin.php";
include "../includes/connexion.php";

// Récupérer les formations pour filtre
$formations = $pdo->query("SELECT id, titre FROM formations")->fetchAll(PDO::FETCH_ASSOC);

// Filtre
$filter = "";
$params = [];

if(isset($_GET['id_formation']) && $_GET['id_formation'] != "") {
    $filter = "WHERE inscriptions.id_formation = ?";
    $params[] = $_GET['id_formation'];
}

// Requête inscriptions + JOIN formations
$sql = "SELECT inscriptions.*, formations.titre
        FROM inscriptions
        JOIN formations ON inscriptions.id_formation = formations.id
        $filter
        ORDER BY date_inscription DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$inscriptions = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<h2>Liste des inscriptions</h2>

<form method="GET">
  <label>Filtrer par formation :</label>

  <select name="id_formation">
    <option value="">-- Toutes les formations --</option>

    <?php foreach($formations as $f): ?>
      <option value="<?= $f['id'] ?>" 
        <?= (isset($_GET['id_formation']) && $_GET['id_formation']==$f['id']) ? "selected" : "" ?>>
        <?= htmlspecialchars($f['titre']) ?>
      </option>
    <?php endforeach; ?>
  </select>

  <button class="btn" type="submit">Filtrer</button>
  <a class="btn danger" href="admin_formations.php">⬅ Retour</a>
</form>

<table>
  <tr>
    <th>Nom</th>
    <th>Email</th>
    <th>Téléphone</th>
    <th>Formation</th>
    <th>Date</th>
  </tr>

  <?php foreach($inscriptions as $i): ?>
    <tr>
      <td><?= htmlspecialchars($i['nom']." ".$i['prenom']) ?></td>
      <td><?= htmlspecialchars($i['email']) ?></td>
      <td><?= htmlspecialchars($i['tel']) ?></td>
      <td><?= htmlspecialchars($i['titre']) ?></td>
      <td><?= htmlspecialchars($i['date_inscription']) ?></td>
    </tr>
  <?php endforeach; ?>
</table>

<?php include "../includes/footer_admin.php"; ?>
