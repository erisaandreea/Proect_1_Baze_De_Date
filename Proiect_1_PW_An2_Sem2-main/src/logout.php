<?php
session_start();
include('connect1.php');

if (isset($_SESSION['user_id'])) {

    $stmt = $con->prepare("UPDATE utilizatori SET remember_token = NULL WHERE id = :id");
    $stmt->execute([
        ':id' => $_SESSION['user_id']
    ]);
}

// Distrugem sesiunea
session_unset();
session_destroy();

// Ștergem cookie-ul remember_token
setcookie('remember_token', '', time() - 3600, '/');

// Ștergem și alte cookie-uri dacă există
setcookie('username', '', time() - 3600, '/');
setcookie('user_id', '', time() - 3600, '/');

// Redirecționăm utilizatorul
header("Location: index.php");
exit();
?>