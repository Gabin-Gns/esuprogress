<?php
require_once "../config.php";
if (!is_logged() || $_SESSION['user']['role'] != 'gestionnaire') redirect("/login/login.php");

if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $st = ($_GET['action'] == 'accept') ? 'validee' : 'refusee';
    $pdo->prepare("UPDATE demandes SET statut=? WHERE id=?")->execute([$st, $id]);
    set_flash("success", "Statut mis à jour.");
    redirect("/gestionnaire/dashboard.php");
}

$demandes = $pdo->query("SELECT d.*, u.nom, u.prenom FROM demandes d JOIN utilisateurs u ON d.id_client = u.id ORDER BY d.date_demande DESC")->fetchAll();
require_once "../includes/header.php";
?>
<h5 class="fw-bold mb-4 text-dark">Administration</h5>
<?= get_flash() ?>
<div class="card border-0 shadow-sm">
    <table class="table table-hover align-middle mb-0">
        <thead class="bg-light"><tr><th class="ps-4">Élève</th><th>Cours</th><th>Créneau</th><th>Statut</th><th class="text-end pe-4">Action</th></tr></thead>
        <tbody>
            <?php foreach($demandes as $d): ?>
            <tr>
                <td class="ps-4 fw-bold"><?= e($d['nom'].' '.$d['prenom']) ?></td>
                <td><?= e($d['matiere']) ?></td>
                <td><?= e($d['creneau']) ?></td>
                <td><span class="badge <?= $d['statut']=='en_attente'?'bg-warning text-dark':($d['statut']=='validee'?'bg-success':'bg-danger') ?>"><?= $d['statut'] ?></span></td>
                <td class="text-end pe-4">
                    <?php if($d['statut']=='en_attente'): ?>
                        <a href="?action=accept&id=<?= $d['id'] ?>" class="btn btn-sm btn-success text-white"><i class="fas fa-check"></i></a>
                        <a href="?action=refuse&id=<?= $d['id'] ?>" class="btn btn-sm btn-outline-danger"><i class="fas fa-times"></i></a>
                    <?php else: ?> - <?php endif; ?>
                </td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>
<?php include "../includes/footer.php"; ?>