<?php
require_once "../config.php";
if (!is_logged() || $_SESSION['user']['role'] != 'gestionnaire') redirect("/login/login.php");
require_once "../includes/header.php";
?>
<div class="container py-5"><h3 class="fw-bold">Paramètres</h3><p>Configuration du site...</p></div>
<?php include "../includes/footer.php"; ?>