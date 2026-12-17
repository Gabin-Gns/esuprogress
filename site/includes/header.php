<?php require_once __DIR__ . '/../config.php'; ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EsuProgress - Intranet</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        :root { --esu-blue: #003399; --bg-app: #f0f2f5; }
        body { font-family: 'Inter', sans-serif; background-color: var(--bg-app); color: #1f2937; height: 100vh; overflow: hidden; }
        
        /* Layout Connecté */
        .app-container { display: flex; height: 100vh; }
        .sidebar { width: 260px; background: var(--esu-blue); color: white; display: flex; flex-direction: column; padding: 1.5rem; box-shadow: 4px 0 10px rgba(0,0,0,0.1); z-index: 1000; }
        .sidebar a.logo-link { text-decoration: none; color: white; display: flex; align-items: center; gap: 10px; margin-bottom: 3rem; }
        
        /* Liens Sidebar */
        .nav-link-app { color: rgba(255,255,255,0.7); padding: 12px 15px; border-radius: 8px; margin-bottom: 5px; font-weight: 500; text-decoration: none; display: flex; align-items: center; gap: 12px; transition: 0.2s; }
        .nav-link-app:hover { background-color: rgba(255,255,255,0.1); color: white; }
        .nav-link-app.active { background-color: white; color: var(--esu-blue); font-weight: 600; }
        .nav-link-app i { width: 20px; text-align: center; }

        /* Contenu Principal */
        .main-content { flex: 1; display: flex; flex-direction: column; height: 100%; overflow: hidden; }
        .page-content { flex: 1; padding: 2rem; overflow-y: auto; }
        
        /* Layout Public */
        .navbar-public { background: white; box-shadow: 0 2px 10px rgba(0,0,0,0.05); }
    </style>
</head>
<body>

<?php if (is_logged()): ?>
<div class="app-container">
    
    <div class="sidebar d-none d-lg-flex">
        <a href="<?= URL ?>/index.php" class="logo-link">
            <i class="fas fa-graduation-cap fa-2x"></i>
            <span class="fw-bold fs-4">EsuProgress</span>
        </a>
        
        <nav class="flex-grow-1">
            <small class="text-uppercase fw-bold opacity-50 mb-3 d-block" style="font-size: 0.7rem;">Menu</small>
            
            <?php if ($_SESSION['user']['role'] == 'client'): ?>
                <a href="<?= URL ?>/client/planning.php" class="nav-link-app <?= strpos($_SERVER['PHP_SELF'], 'planning.php') ? 'active' : '' ?>">
                    <i class="fas fa-th-large"></i> Tableau de bord
                </a>
                <a href="<?= URL ?>/client/demande.php" class="nav-link-app <?= strpos($_SERVER['PHP_SELF'], 'demande.php') ? 'active' : '' ?>">
                    <i class="fas fa-calendar-plus"></i> Réserver
                </a>
            
            <?php else: ?>
                <a href="<?= URL ?>/gestionnaire/dashboard.php" class="nav-link-app active">
                    <i class="fas fa-chart-line"></i> Administration
                </a>
                <a href="<?= URL ?>/gestionnaire/parametres.php" class="nav-link-app">
                    <i class="fas fa-cogs"></i> Paramètres
                </a>
            <?php endif; ?>
        </nav>

        <div class="mt-auto pt-4 border-top border-secondary border-opacity-25">
            <a href="<?= URL ?>/login/logout.php" class="nav-link-app text-danger hover-white">
                <i class="fas fa-sign-out-alt"></i> Déconnexion
            </a>
        </div>
    </div>

    <div class="main-content">
        <header class="bg-white border-bottom py-2 px-4 d-flex justify-content-between align-items-center" style="height: 70px;">
            <div class="d-flex align-items-center">
                <h5 class="m-0 fw-bold text-dark">Espace <?= ucfirst($_SESSION['user']['role']) ?></h5>
            </div>

            <div class="d-flex align-items-center gap-4">
                <a href="<?= URL ?>/client/profil.php" class="text-decoration-none d-flex align-items-center gap-3 border-start ps-3" title="Modifier mon profil">
                    <div class="text-end lh-1 d-none d-sm-block">
                        <div class="fw-bold small text-dark"><?= e($_SESSION['user']['prenom']) ?></div>
                        <div class="text-muted" style="font-size: 0.75rem; text-transform: uppercase;"><?= e($_SESSION['user']['nom']) ?></div>
                    </div>
                    <div class="bg-warning rounded-circle text-dark d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width:40px;height:40px;">
                        <?= substr($_SESSION['user']['prenom'],0,1) ?>
                    </div>
                </a>
            </div>
        </header>

        <div class="page-content">

<?php else: ?>
    <style>body { height: auto !important; overflow-y: auto !important; }</style>

    <nav class="navbar navbar-expand-lg fixed-top navbar-public py-3">
      <div class="container">
        <a class="navbar-brand fw-bold fs-4" href="<?= URL ?>/index.php" style="color:var(--esu-blue)">
            <i class="fas fa-graduation-cap me-2"></i>EsuProgress
        </a>

        <div class="ms-auto">
            <a href="<?= URL ?>/login/login.php" class="fw-bold text-dark text-decoration-none me-3">Connexion</a>
            <a href="<?= URL ?>/login/register.php" class="btn btn-primary rounded-pill px-4" style="background-color:var(--esu-blue)">Inscription</a>
        </div>
      </div>
    </nav>
    
    <div class="d-flex flex-column min-vh-100">
        <div style="height: 80px;"></div>
<?php endif; ?>