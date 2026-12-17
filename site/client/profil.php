<?php
require_once "../config.php";
if (!is_logged()) redirect("/login/login.php");

if (isset($_POST['delete_account'])) {
    $pdo->prepare("DELETE FROM utilisateurs WHERE id=?")->execute([$_SESSION['user']['id']]);
    session_destroy();
    header("Location: " . URL . "/index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !isset($_POST['delete_account'])) {
    $id = $_SESSION['user']['id'];
    
    if (isset($_POST['email']) && $_POST['email'] != $_SESSION['user']['email']) {
        $check = $pdo->prepare("SELECT id FROM utilisateurs WHERE email=? AND id!=?");
        $check->execute([$_POST['email'], $id]);
        if ($check->fetch()) {
            set_flash("danger", "Cet email est déjà utilisé.");
        } else {
            $pdo->prepare("UPDATE utilisateurs SET email=? WHERE id=?")->execute([$_POST['email'], $id]);
            $_SESSION['user']['email'] = $_POST['email'];
            set_flash("success", "Email mis à jour.");
        }
    }
    if (!empty($_POST['new_pass'])) {
        $hash = password_hash($_POST['new_pass'], PASSWORD_DEFAULT);
        $pdo->prepare("UPDATE utilisateurs SET password=? WHERE id=?")->execute([$hash, $id]);
        set_flash("success", "Mot de passe modifié avec succès.");
    }
    redirect("/client/profil.php");
}
require_once "../includes/header.php";
?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="text-center mb-4">
            <div class="bg-white rounded-circle shadow-sm d-inline-flex align-items-center justify-content-center p-1 mb-3" style="width:100px; height:100px;">
                <div class="bg-warning rounded-circle w-100 h-100 d-flex align-items-center justify-content-center fw-bold display-4 text-dark"><?= substr($_SESSION['user']['prenom'],0,1) ?></div>
            </div>
            <h4 class="fw-bold mb-0"><?= e($_SESSION['user']['prenom']) . ' ' . e($_SESSION['user']['nom']) ?></h4>
            <p class="text-muted small">Étudiant ESUPEC</p>
        </div>
        <div class="card border-0 shadow-sm p-4 mb-5">
            <h6 class="fw-bold mb-4 text-primary text-uppercase small ls-1">Informations personnelles</h6>
            <?= get_flash() ?>
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Email Institutionnel</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="far fa-envelope"></i></span>
                        <input name="email" type="email" class="form-control bg-light border-0" value="<?= e($_SESSION['user']['email']) ?>" required>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted">Nouveau mot de passe</label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-0"><i class="fas fa-lock"></i></span>
                        <input name="new_pass" type="password" class="form-control bg-light border-0" placeholder="••••••••">
                    </div>
                </div>
                <div class="d-grid mt-5">
                    <button class="btn btn-primary fw-bold py-2" style="background-color: var(--esu-blue);">Enregistrer les modifications</button>
                </div>
            </form>
        </div>
        <div class="text-center">
            <form method="POST" onsubmit="return confirm('⚠️ Attention : Cette action est irréversible. Voulez-vous vraiment supprimer votre compte ?');">
                <button name="delete_account" class="btn btn-link text-muted text-decoration-none small" style="font-size: 0.85rem;"><i class="far fa-trash-alt me-1"></i> Supprimer mon compte</button>
            </form>
        </div>
    </div>
</div>
<style>button[name="delete_account"]:hover { color: #dc3545 !important; }</style>
<?php include "../includes/footer.php"; ?>