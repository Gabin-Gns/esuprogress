<?php
require_once "../includes/header.php";
if (!is_logged() || $_SESSION['user']['role'] != 'client') redirect("/login/login.php");

$slots = [
    "08:00 - 08:50", "08:50 - 09:40", "10:00 - 10:50", "10:50 - 11:40",
    "13:20 - 14:10", "14:10 - 15:00", "15:20 - 16:10", "16:10 - 17:00", "17:00 - 17:50"
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $matiere_choisie = $_POST['prof_select'];
    $req = $pdo->prepare("INSERT INTO demandes (id_client, matiere, creneau, message, statut) VALUES (?, ?, ?, ?, 'en_attente')");
    $req->execute([$_SESSION['user']['id'], $matiere_choisie, $_POST['creneau'], $_POST['message']]);
    set_flash("success", "Demande envoyée au secrétariat !");
    redirect("/client/planning.php");
}
?>
<div class="row justify-content-center">
    <div class="col-md-9 col-lg-7">
        <div class="card border-0 shadow rounded-4 p-5">
            <h4 class="fw-bold mb-4 text-dark"><i class="fas fa-calendar-plus text-primary me-2"></i>Réserver un cours</h4>
            <form method="POST">
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Matière & Enseignant</label>
                    <select name="prof_select" class="form-select form-select-lg bg-light border-0" required>
                        <option value="" disabled selected>Faites votre choix...</option>
                        <optgroup label="Enseignement Général">
                            <option value="Maths (Mr Achech)">Maths - Mr Achech M.</option>
                            <option value="Culture G. (Mme Rouillard)">Culture G. & Expression - Mme Rouillard S.</option>
                            <option value="Anglais (Mme Langourieux)">Anglais - Mme Langourieux M.</option>
                            <option value="CEJM (Mme Le Berre)">CEJM - Mme Le Berre V.</option>
                        </optgroup>
                        <optgroup label="Informatique / Cyber-Sécurité">
                            <option value="Cyber-Sécurité (Mr Demey)">Support & Cyber - Mr Demey J.</option>
                            <option value="Cyber-Sécurité (Mr Menard)">Support & Cyber - Mr Menard J.</option>
                            <option value="Cyber-Sécurité (Mme Richer)">Support & Cyber - Mme Richer K.</option>
                        </optgroup>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Créneau (50 min)</label>
                    <select name="creneau" class="form-select form-select-lg bg-light border-0" required>
                        <?php foreach($slots as $s): ?>
                            <option value="<?= $s ?>"><?= $s ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-bold text-muted text-uppercase">Message (Optionnel)</label>
                    <textarea name="message" class="form-control bg-light border-0" rows="3" placeholder="Ex: Besoin d'aide sur le chapitre 4..."></textarea>
                </div>
                <div class="d-grid">
                    <button class="btn btn-primary py-3 fw-bold" style="background-color: var(--esu-blue);">Envoyer la demande</button>
                </div>
            </form>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>