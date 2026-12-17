<?php
require_once "../config.php";
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email = ?");
    $check->execute([$_POST['email']]);
    if ($check->fetch()) {
        set_flash("danger", "Cet email est déjà utilisé.");
    } else {
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, password, role) VALUES (?, ?, ?, ?, 'client')";
        $pdo->prepare($sql)->execute([$_POST['nom'], $_POST['prenom'], $_POST['email'], password_hash($_POST['password'], PASSWORD_DEFAULT)]);
        redirect("/login/login.php");
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
<div class="card p-5 shadow-lg" style="width:400px">
    <h2 class="fw-bold text-center mb-4" style="color:#003399">Inscription</h2>
    <?= get_flash() ?>
    <form method="POST">
        <div class="row g-2 mb-3"><div class="col"><input name="prenom" class="form-control" placeholder="Prénom" required></div><div class="col"><input name="nom" class="form-control" placeholder="Nom" required></div></div>
        <div class="mb-3"><input name="email" class="form-control" placeholder="Email" required></div>
        <div class="mb-4"><input name="password" type="password" class="form-control" placeholder="Mot de passe" required></div>
        <button class="btn btn-primary w-100 fw-bold" style="background-color:#003399">S'inscrire</button>
    </form>
    <div class="text-center mt-3"><a href="login.php">Connexion</a></div>
</div>
</body></html>