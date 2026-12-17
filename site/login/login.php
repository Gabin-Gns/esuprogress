<?php
require_once "../config.php"; 
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $req = $pdo->prepare("SELECT * FROM utilisateurs WHERE email = ?");
    $req->execute([$_POST['email']]);
    $user = $req->fetch();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user'] = $user;
        redirect($user['role'] == 'gestionnaire' ? "/gestionnaire/dashboard.php" : "/client/planning.php");
    } else {
        set_flash("danger", "Erreur identifiants.");
    }
}
?>
<!DOCTYPE html>
<html lang="fr"><head><meta charset="UTF-8"><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light d-flex align-items-center justify-content-center vh-100">
<div class="card p-5 shadow-lg" style="width:400px">
    <h2 class="fw-bold text-center mb-4" style="color:#003399">Connexion</h2>
    <?= get_flash() ?>
    <form method="POST">
        <div class="mb-3"><input name="email" class="form-control" placeholder="Email" required></div>
        <div class="mb-4"><input name="password" type="password" class="form-control" placeholder="Mot de passe" required></div>
        <button class="btn btn-primary w-100 fw-bold" style="background-color:#003399">Se connecter</button>
    </form>
    <div class="text-center mt-3"><a href="register.php">Créer un compte</a></div>
</div>
</body></html>