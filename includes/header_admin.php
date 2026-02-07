<?php
session_start();
if(!isset($_SESSION['admin'])) {
  header("Location: ../login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <title>Admin - Form'Campus</title>
  
  <!-- IMPORTANT : chemin CSS depuis /admin -->
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<header>
  <h1>Admin - Form’Campus</h1>
  <nav>
    <a href="../index.php">Accueil</a>
    <a href="admin_formations.php">Formations</a>
    <a href="admin_inscriptions.php">Inscriptions</a>
    <a href="../logout.php">Déconnexion</a>
  </nav>
</header>

<main>
