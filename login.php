<?php
include "includes/header.php";
include "includes/connexion.php";

// Si admin déjà connecté
if(isset($_SESSION['admin'])) {
    header("Location: admin/admin_formations.php");
    exit;
}

// Traitement formulaire
if(isset($_POST['login'])) {

    $login = $_POST['login'];
    $password = hash("sha256", $_POST['password']);

    $stmt = $pdo->prepare("SELECT * FROM users WHERE login=? AND password=?");
    $stmt->execute([$login, $password]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user) {
        $_SESSION['admin'] = $user['login'];
        header("Location: admin/admin_formations.php");
        exit;
    } else {
        $error = "Login ou mot de passe incorrect";
    }
}
?>

<h2>Connexion Admin</h2>

<form method="POST">
  <label>Login :</label>
  <input type="text" name="login" required>

  <label>Mot de passe :</label>
  <input type="password" name="password" required>

  <button class="btn" type="submit">Se connecter</button>
</form>

<?php if(isset($error)) echo "<p class='error'>$error</p>"; ?>

<br>
<a class="btn" href="index.php">⬅ Retour accueil</a>

<?php include "includes/footer.php"; ?>
