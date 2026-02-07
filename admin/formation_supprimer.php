<?php
session_start();
if(!isset($_SESSION['admin'])) header("Location: ../login.php");

include "../includes/connexion.php";

$id = (int) $_GET['id'];

$stmt = $pdo->prepare("DELETE FROM formations WHERE id=?");
$stmt->execute([$id]);

header("Location: admin_formations.php");
exit;
