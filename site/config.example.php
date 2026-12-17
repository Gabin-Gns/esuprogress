<?php
ob_start();
// IMPORTANT : Si vous accédez au site via http://localhost/EsuProgress, laissez cette ligne ainsi :
define('URL', '/esuprogress/site');

session_set_cookie_params(['httponly' => true, 'samesite' => 'Strict']);
session_start();

try {
    // Laragon utilise par défaut "root" sans mot de passe (""), c'est donc parfait ici.
    $pdo = new PDO(
        'mysql:host=localhost;dbname=esuprogress;charset=utf8mb4',
        'utilisateur_mysql',
        'mot_de_passe_mysql'
    );
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch(Exception $e) {
    die("Erreur BDD : " . $e->getMessage());
}

function e($s) { return htmlspecialchars($s ?? '', ENT_QUOTES, 'UTF-8'); }
function is_logged() { return isset($_SESSION['user']); }
function redirect($path) { header("Location: " . URL . $path); exit; }

function set_flash($type, $message) { $_SESSION['flash'] = ['type' => $type, 'message' => $message]; }
function get_flash() {
    if (isset($_SESSION['flash'])) {
        $f = $_SESSION['flash']; unset($_SESSION['flash']);
        return "<div class='alert alert-{$f['type']} alert-dismissible fade show border-0 shadow-sm small'>{$f['message']}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } return '';
}
?>