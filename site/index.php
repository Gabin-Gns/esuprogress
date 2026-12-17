<?php include "includes/header.php"; ?>

<div class="container py-5 flex-grow-1 d-flex flex-column justify-content-center">
    <div class="row align-items-center py-5">
        <div class="col-lg-6">
            <h1 class="display-4 fw-bold mb-4 lh-sm text-dark">L'Excellence du <br><span style="color: #003399;">Soutien Scolaire.</span></h1>
            <p class="lead text-muted mb-5">Un accompagnement pédagogique sur-mesure pour garantir la réussite de chaque étudiant.</p>
            <div class="d-flex gap-3">
                <?php if(!is_logged()): ?>
                    <a href="login/register.php" class="btn btn-primary btn-lg px-5 py-3 shadow-sm" style="background-color:#003399">Créer un compte</a>
                <?php else: ?>
                    <a href="client/planning.php" class="btn btn-primary btn-lg px-5 py-3 shadow-sm" style="background-color:#003399">Mon Espace</a>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-lg-6 text-center">
            <img src="img/EsuProgress.jpg" class="img-fluid rounded-4 shadow-lg p-4 bg-white" alt="Logo EsuProgress">
        </div>
    </div>
</div>

<footer class="bg-white border-top py-4 mt-auto">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8">
                <h5 class="fw-bold mb-1" style="color: #003399;">EsuProgress</h5>
                <p class="text-muted mb-0 small" style="font-size: 0.9rem;">
                    Projet BTS SIO1 - ESUPEC Cholet. <span class="mx-2 text-secondary">|</span> 
                    <a href="mentions.php" class="text-muted text-decoration-none hover-underline">Mentions Légales</a>
                </p>
            </div>
            <div class="col-md-4 text-center text-md-end">
                <div class="d-flex gap-3 justify-content-center justify-content-md-end">
                    <a href="https://www.saintemarie-cholet.eu/esupec/" target="_blank" class="text-decoration-none"><i class="fas fa-globe fa-lg" style="color: #003399;"></i></a>
                    <a href="https://www.instagram.com/esupeccholet/" target="_blank" class="text-decoration-none"><i class="fab fa-instagram fa-lg fw-bold" style="color: #003399; font-size: 1.4rem;"></i></a>
                </div>
            </div>
        </div>
    </div>
</footer>
<?php include "includes/footer.php"; ?>