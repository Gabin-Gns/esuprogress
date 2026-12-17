<?php
require_once "../config.php"; 
if (!is_logged() || $_SESSION['user']['role'] != 'client') redirect("/login/login.php");

if (isset($_GET['cancel'])) {
    $id = intval($_GET['cancel']);
    $pdo->prepare("DELETE FROM demandes WHERE id=? AND id_client=?")->execute([$id, $_SESSION['user']['id']]);
    set_flash("success", "Cours annulé.");
    redirect("/client/planning.php");
}

$req = $pdo->prepare("SELECT * FROM demandes WHERE id_client = ? ORDER BY date_demande DESC");
$req->execute([$_SESSION['user']['id']]);
$cours = $req->fetchAll();

$team_profs = [
    ['nom' => 'Achech M.', 'mat' => 'Mathématiques', 'civ' => 'Mr', 'color' => 'text-primary'],
    ['nom' => 'Rouillard S.', 'mat' => 'Culture G.', 'civ' => 'Mme', 'color' => 'text-danger'],
    ['nom' => 'Langourieux M.', 'mat' => 'Anglais', 'civ' => 'Mme', 'color' => 'text-info'],
    ['nom' => 'Le Berre V.', 'mat' => 'CEJM', 'civ' => 'Mme', 'color' => 'text-success'],
    ['nom' => 'Demey J.', 'mat' => 'Cyber-Sécu', 'civ' => 'Mr', 'color' => 'text-dark'],
    ['nom' => 'Menard J.', 'mat' => 'Cyber-Sécu', 'civ' => 'Mr', 'color' => 'text-dark'],
    ['nom' => 'Richer K.', 'mat' => 'Cyber-Sécu', 'civ' => 'Mme', 'color' => 'text-dark'],
];

require_once "../includes/header.php"; 
?>

<div class="row g-4">
    <div class="col-lg-8">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h4 class="fw-bold m-0 text-dark">Mon Planning</h4>
        </div>
        <?= get_flash() ?>
        <div class="row g-3">
            <?php if(empty($cours)): ?>
                <div class="col-12 text-center py-5 bg-white rounded-4 shadow-sm">
                    <div class="text-muted mb-3 opacity-25"><i class="fas fa-calendar-day fa-4x"></i></div>
                    <h5 class="text-muted">Aucun cours planifié</h5>
                    <a href="demande.php" class="btn btn-link">Réserver maintenant</a>
                </div>
            <?php else: ?>
                <?php foreach($cours as $c): ?>
                <div class="col-md-6">
                    <div class="card p-3 h-100 border-0 shadow-sm position-relative">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <?php 
                            $badge='bg-secondary'; $txt='Terminé';
                            if($c['statut']=='en_attente') { $badge='bg-warning text-dark'; $txt='En attente'; }
                            if($c['statut']=='validee') { $badge='bg-success'; $txt='Validé'; }
                            if($c['statut']=='refusee') { $badge='bg-danger'; $txt='Refusé'; }
                            ?>
                            <span class="badge <?= $badge ?>"><?= $txt ?></span>
                            <?php if($c['statut']!='refusee'): ?>
                                <a href="?cancel=<?= $c['id'] ?>" class="text-danger opacity-50 hover-opacity-100" onclick="return confirm('Annuler ?');"><i class="fas fa-trash-alt"></i></a>
                            <?php endif; ?>
                        </div>
                        <h6 class="fw-bold text-primary mb-1 text-truncate"><?= e($c['matiere']) ?></h6>
                        <div class="d-flex align-items-center gap-2 text-dark bg-light p-2 rounded mb-2 mt-2">
                            <i class="far fa-clock text-muted"></i> <span class="fw-bold"><?= e($c['creneau']) ?></span>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card border-0 shadow-sm p-4 h-100">
            <h5 class="fw-bold mb-4">Équipe Pédagogique</h5>
            <div class="vstack gap-3">
                <?php foreach($team_profs as $p): ?>
                    <div class="d-flex align-items-center gap-3 border-bottom pb-2">
                        <div class="bg-light rounded-circle <?= $p['color'] ?> fw-bold d-flex align-items-center justify-content-center" style="width:40px; height:40px;">
                            <?= substr($p['nom'],0,1) ?>
                        </div>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark" style="font-size:0.9rem"><?= $p['civ'] ?> <?= $p['nom'] ?></h6>
                            <small class="text-muted"><?= $p['mat'] ?></small>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
<?php include "../includes/footer.php"; ?>